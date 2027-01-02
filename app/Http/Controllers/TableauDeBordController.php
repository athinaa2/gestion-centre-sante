<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class TableauDeBordController extends Controller
{
    // Arrivée après connexion : chacun vers son tableau de bord
    public function accueil()
    {
        $role = auth()->user()->role;

        if ($role === 'patient' && $this->profil('patients')) {
            return redirect('/patient/dashboard');
        }
        if ($role === 'doctor' && $this->profil('doctors')) {
            return redirect('/doctor/agenda');
        }

        return view('home'); // infirmier, admin : à compléter par les responsables
    }

    public function patient()
    {
        abort_unless(auth()->user()->role === 'patient', 403);
        $id = $this->profil('patients');
        abort_unless($id, 403);

        $aVenir = DB::table('appointments')->where('patient_id', $id)->where('starts_at', '>=', now());

        $prochain = DB::table('appointments as a')
            ->join('exam_types as e', 'e.id', '=', 'a.exam_type_id')
            ->join('rooms as s', 's.id', '=', 'a.room_id')
            ->join('doctors as d', 'd.id', '=', 'a.doctor_id')
            ->join('users as u', 'u.id', '=', 'd.user_id')
            ->where('a.patient_id', $id)
            ->where('a.starts_at', '>=', now())
            ->whereIn('a.status', ['pending', 'confirmed'])
            ->orderBy('a.starts_at')
            ->select('a.starts_at', 'a.status', 'e.name as examen', 'e.preparation', 's.name as salle', 'u.last_name', 'u.first_name')
            ->first();

        return response()->view('tableau.patient', [
            'confirmes' => (clone $aVenir)->where('status', 'confirmed')->count(),
            'enAttente' => (clone $aVenir)->where('status', 'pending')->count(),
            'comptesRendus' => DB::table('reports as r')->join('appointments as a', 'a.id', '=', 'r.appointment_id')
                ->where('a.patient_id', $id)->where('r.status', 'validated')->distinct()->count('r.appointment_id'),
            'prochain' => $prochain,
            'nonLues' => DB::table('notifications')->where('user_id', auth()->id())->whereNull('read_at')->count(),
            'notifications' => DB::table('notifications')->where('user_id', auth()->id())
                ->orderByDesc('created_at')->limit(3)->get(),
        ])->header('Cache-Control', 'no-store');
    }

    public function medecin()
    {
        abort_unless(auth()->user()->role === 'doctor', 403);
        $id = $this->profil('doctors');
        abort_unless($id, 403);

        $agenda = $this->rendezVous($id)
            ->whereDate('a.starts_at', today())
            ->whereIn('a.status', ['confirmed', 'completed'])
            ->orderBy('a.starts_at')
            ->get()
            ->each(function ($rdv) {
                $rdv->alerte = $this->lisible($rdv->contraindications) ?? $this->lisible($rdv->allergies);
            });

        // Examens passés ou terminés sans compte rendu validé
        $aRediger = $this->rendezVous($id)
            ->whereIn('a.status', ['confirmed', 'completed'])
            ->where('a.starts_at', '<=', now())
            ->whereNotExists(fn ($q) => $q->selectRaw('1')->from('reports as r')
                ->whereColumn('r.appointment_id', 'a.id')->where('r.status', 'validated'))
            ->orderByDesc('a.starts_at');

        $demandes = $this->rendezVous($id)->where('a.status', 'pending')->where('a.starts_at', '>=', now());

        return response()->view('tableau.medecin', [
            'agenda' => $agenda,
            'nombreARediger' => (clone $aRediger)->count(),
            'aRediger' => $aRediger->limit(5)->get(),
            'nombreDemandes' => (clone $demandes)->count(),
            'demandes' => $demandes->orderBy('a.starts_at')->limit(3)->get(),
            'prochain' => $agenda->first(fn ($rdv) => $rdv->status === 'confirmed' && $rdv->starts_at >= now()->toDateTimeString()),
        ])->header('Cache-Control', 'no-store');
    }

    // Rendez-vous d'UN médecin (RG8)
    private function rendezVous(int $medecin)
    {
        return DB::table('appointments as a')
            ->join('patients as p', 'p.id', '=', 'a.patient_id')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->join('exam_types as e', 'e.id', '=', 'a.exam_type_id')
            ->join('rooms as s', 's.id', '=', 'a.room_id')
            ->leftJoin('medical_records as m', 'm.patient_id', '=', 'p.id')
            ->where('a.doctor_id', $medecin)
            ->select('a.id', 'a.starts_at', 'a.status', 'e.name as examen', 's.name as salle',
                'u.last_name', 'u.first_name', 'm.contraindications', 'm.allergies')
            ->selectSub(
                DB::table('reports')->select('status')->whereColumn('appointment_id', 'a.id')->orderByDesc('version')->limit(1),
                'statut_rapport'
            );
    }

    private function profil(string $table): ?int
    {
        return DB::table($table)->where('user_id', auth()->id())->value('id');
    }

    private function lisible(?string $valeur): ?string
    {
        if (blank($valeur)) {
            return null;
        }

        try {
            return Crypt::decryptString($valeur);
        } catch (\Illuminate\Contracts\Encryption\DecryptException) {
            return $valeur;
        }
    }
}
