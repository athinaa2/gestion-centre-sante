<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SpecialtyRequest;
use App\Models\Specialty;

class SpecialtyController extends Controller
{
    public function index()
    {
        return view('admin.specialties.index', [
            'specialties' => Specialty::orderBy('name')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.specialties.form', ['specialty' => new Specialty]);
    }

    public function store(SpecialtyRequest $request)
    {
        Specialty::create($request->validated());

        return to_route('admin.specialties.index')->with('success', 'Spécialité ajoutée.');
    }

    public function edit(Specialty $specialty)
    {
        return view('admin.specialties.form', compact('specialty'));
    }

    public function update(SpecialtyRequest $request, Specialty $specialty)
    {
        $specialty->update($request->validated());

        return to_route('admin.specialties.index')->with('success', 'Spécialité modifiée.');
    }

    public function destroy(Specialty $specialty)
    {
        if ($specialty->doctors()->exists() || $specialty->examTypes()->exists()) {
            return back()->withErrors(['name' => 'Spécialité utilisée par un médecin ou un examen : suppression impossible.']);
        }

        $specialty->delete();

        return to_route('admin.specialties.index')->with('success', 'Spécialité supprimée.');
    }
}
