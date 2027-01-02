<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AccountReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.account-requests', [
            'requests' => AccountRequest::orderByRaw("status = 'pending' desc")->latest()->simplePaginate(15),
        ]);
    }

    public function approve(AccountRequest $accountRequest): RedirectResponse
    {
        $user = DB::transaction(function () use ($accountRequest) {
            // Verrou : deux clics simultanés ne créent pas deux comptes.
            $pending = AccountRequest::whereKey($accountRequest->id)->lockForUpdate()->first();

            if ($pending->status !== 'pending' || User::where('email', $pending->email)->exists()) {
                return null;
            }

            $user = new User;
            $user->forceFill([
                'first_name' => $pending->first_name,
                'last_name' => $pending->last_name,
                'email' => $pending->email,
                'password' => Hash::make(Str::random(64)),
                'role' => 'patient', // fixé par le serveur
                'is_active' => true,
            ])->save();

            DB::table('patients')->insert([
                'user_id' => $user->id,
                'birth_date' => $pending->birth_date->toDateString(),
                'gender' => $pending->gender,
                'phone' => $pending->phone,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->decide($pending, 'approved');
            AuditLog::record('account_request_approved', 'success', null, 'account_request', $pending->id);

            return $user;
        });

        if (! $user) {
            return back()->with('error', 'Demande déjà traitée, ou un compte utilise déjà cet e-mail.');
        }

        $link = route('password.reset', [
            'token' => Password::broker()->createToken($user),
            'email' => $user->email,
        ]);

        // Affiché une seule fois, jamais écrit dans le journal.
        return back()->with('status', 'Compte patient créé.')->with('reset_link', $link);
    }

    public function reject(Request $request, AccountRequest $accountRequest): RedirectResponse
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:255']]);

        $done = DB::transaction(function () use ($accountRequest, $data) {
            $pending = AccountRequest::whereKey($accountRequest->id)->lockForUpdate()->first();

            if ($pending->status !== 'pending') {
                return false;
            }

            $this->decide($pending, 'rejected', $data['rejection_reason']);
            AuditLog::record('account_request_rejected', 'success', null, 'account_request', $pending->id);

            return true;
        });

        return $done
            ? back()->with('status', 'Demande refusée.')
            : back()->with('error', 'Demande déjà traitée.');
    }

    private function decide(AccountRequest $accountRequest, string $status, ?string $reason = null): void
    {
        $accountRequest->forceFill([
            'status' => $status,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => $reason,
        ])->save();
    }
}
