<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\ExamType;

class PublicCatalogueController extends Controller
{
    public function doctors()
    {
        // Seuls les comptes actifs sont affichés.
        $doctors = Doctor::with(['user', 'specialty', 'availabilities'])
            ->whereHas('user', fn ($query) => $query->where('is_active', true))
            ->get()
            ->sortBy('name');

        return view('public.doctors', [
            'doctors' => $doctors,
            'specialties' => $doctors->pluck('specialty.name', 'specialty_id')->sort(),
        ]);
    }

    public function exams()
    {
        return view('public.exams', [
            'exams' => ExamType::where('is_active', true)->orderBy('name')->get(),
        ]);
    }
}
