<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DoctorRequest;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DoctorController extends Controller
{
    public function index()
    {
        return view('admin.doctors.index', ['items' => Doctor::with('user')->orderBy('id')->paginate(15)]);
    }

    public function create()
    {
        return $this->form(new Doctor);
    }

    public function store(DoctorRequest $request)
    {
        Doctor::create($request->validated());

        return to_route('admin.doctors.index')->with('success', 'Médecin ajouté.');
    }

    public function edit(Doctor $doctor)
    {
        return $this->form($doctor);
    }

    public function update(DoctorRequest $request, Doctor $doctor)
    {
        $doctor->update($request->validated());

        return to_route('admin.doctors.index')->with('success', 'Médecin modifié.');
    }

    public function destroy(Doctor $doctor)
    {
        $used = collect(['appointments', 'reports', 'prescriptions'])
            ->contains(fn (string $table) => DB::table($table)->where('doctor_id', $doctor->id)->exists());

        if ($used) {
            return back()->withErrors(['name' => 'Médecin lié à des rendez-vous ou des documents : suppression impossible.']);
        }

        $doctor->delete();

        return to_route('admin.doctors.index')->with('success', 'Médecin retiré.');
    }

    private function form(Doctor $doctor)
    {
        return view('admin.doctors.form', [
            'doctor' => $doctor,
            'specialties' => Specialty::orderBy('name')->get(),
            // Comptes du bon rôle qui n'ont pas encore de fiche.
            'users' => User::where('role', 'doctor')
                ->whereNotIn('id', Doctor::pluck('user_id'))
                ->orderBy('last_name')->get(),
        ]);
    }
}
