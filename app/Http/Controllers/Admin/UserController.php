<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public const ROLES = [
        'patient' => 'Patient',
        'doctor' => 'Médecin',
        'nurse' => 'Technicien',
        'admin' => 'Administrateur',
    ];

    public function index(Request $request): View
    {
        $q = trim($request->string('q')->toString());
        $role = $request->string('role')->toString();

        $users = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $query->where(fn ($w) => $w->where('last_name', 'like', $like)
                    ->orWhere('first_name', 'like', $like)
                    ->orWhere('email', 'like', $like));
            })
            ->when(array_key_exists($role, self::ROLES), fn ($query) => $query->where('role', $role))
            ->orderBy('last_name')->orderBy('first_name')
            ->simplePaginate(15)->withQueryString();

        return view('admin.users.index', ['users' => $users, 'roles' => self::ROLES, 'role' => $role]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User, 'roles' => self::ROLES]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = new User;
        $user->forceFill($request->validated() + [
            'password' => Hash::make(Str::random(64)),
            'is_active' => true,
        ])->save();

        AuditLog::record('user_created', 'success', null, 'user', $user->id);

        $link = route('password.reset', [
            'token' => Password::broker()->createToken($user),
            'email' => $user->email,
        ]);

        return to_route('admin.users')->with('status', 'Compte créé.')->with('reset_link', $link);
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user, 'roles' => self::ROLES]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        // Un lien envoyé à l'ancienne adresse ne doit plus servir.
        Password::broker()->deleteToken($user);

        $user->forceFill($request->validated())->save();
        AuditLog::record('user_updated', 'success', null, 'user', $user->id);

        return to_route('admin.users')->with('status', 'Compte modifié.');
    }

    public function toggle(Request $request, User $user): RedirectResponse
    {
        // Empêche aussi de se retrouver sans aucun administrateur actif.
        if ($user->is($request->user())) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $active = ! $user->is_active;

        DB::transaction(function () use ($user, $active) {
            $user->forceFill(['is_active' => $active]);

            if (! $active) {
                $user->forceFill(['remember_token' => Str::random(60)]);
                DB::table('sessions')->where('user_id', $user->id)->delete();
                Password::broker()->deleteToken($user);
            }

            $user->save();
            AuditLog::record($active ? 'user_activated' : 'user_deactivated', 'success', null, 'user', $user->id);
        });

        return back()->with('status', $active ? 'Compte activé.' : 'Compte désactivé.');
    }
}
