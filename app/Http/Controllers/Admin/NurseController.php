<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NurseRequest;
use App\Models\Nurse;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class NurseController extends Controller
{
    public function index()
    {
        return view('admin.nurses.index', ['items' => Nurse::with('user')->orderBy('id')->paginate(15)]);
    }

    public function create()
    {
        return $this->form(new Nurse);
    }

    public function store(NurseRequest $request)
    {
        Nurse::create($request->validated());

        return to_route('admin.nurses.index')->with('success', 'Infirmier ajouté.');
    }

    public function edit(Nurse $nurse)
    {
        return $this->form($nurse);
    }

    public function update(NurseRequest $request, Nurse $nurse)
    {
        $nurse->update($request->validated());

        return to_route('admin.nurses.index')->with('success', 'Infirmier modifié.');
    }

    public function destroy(Nurse $nurse)
    {
        $used = collect(['vitals', 'appointment_checklists'])
            ->contains(fn (string $table) => DB::table($table)->where('nurse_id', $nurse->id)->exists());

        if ($used) {
            return back()->withErrors(['name' => 'Infirmier lié à des constantes ou des préparations : suppression impossible.']);
        }

        $nurse->delete();

        return to_route('admin.nurses.index')->with('success', 'Infirmier retiré.');
    }

    private function form(Nurse $nurse)
    {
        return view('admin.nurses.form', [
            'nurse' => $nurse,
            'services' => Service::orderBy('name')->get(),
            // Comptes du bon rôle qui n'ont pas encore de fiche.
            'users' => User::where('role', 'nurse')
                ->whereNotIn('id', Nurse::pluck('user_id'))
                ->orderBy('last_name')->get(),
        ]);
    }
}
