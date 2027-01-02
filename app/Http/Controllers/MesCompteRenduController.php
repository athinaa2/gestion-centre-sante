<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class MesCompteRenduController extends Controller
{
    // « Mon dossier » : comptes rendus validés et ordonnances du patient
    public function index(Request $request)
    {
        $rapports = $this->valides()->orderByDesc('a.starts_at')->get();

        $patientId = DB::table('patients')->where('user_id', auth()->id())->value('id');
        $ordonnances = DB::table('prescriptions')->where('patient_id', $patientId)->orderByDesc('id')->get();

        $medecins = DB::table('doctors as d')->join('users as u', 'u.id', '=', 'd.user_id')
            ->whereIn('d.id', $rapports->pluck('doctor_id')->merge($ordonnances->pluck('doctor_id')))
            ->select('d.id', 'u.last_name', 'u.first_name')->get()->keyBy('id');

        // Dossier en lecture seule : informations déclarées (chiffrées) et poids relevés
        $dossier = DB::table('medical_records')->where('patient_id', $patientId)->first();
        $infos = [];
        foreach (['medical_history', 'allergies', 'current_treatments', 'contraindications'] as $champ) {
            $infos[$champ] = $this->lisible($dossier->$champ ?? null);
        }
       $rdv = DB::table('appointments')->where('patient_id', $patientId)->get(['starts_at', 'status']);

        $parMois = collect(range(5, 0))->map(function ($i) use ($rdv) {
        $mois = now()->startOfMonth()->subMonths($i);

         return [
        'libelle' => ucfirst($mois->locale('fr')->isoFormat('MMM')),
        'total' => $rdv->filter(fn ($r) => str_starts_with($r->starts_at, $mois->format('Y-m')))->count(),
        ];
        });

        $totaux = [
        'Total' => $rdv->count(),
        'Terminés' => $rdv->where('status', 'completed')->count(),
        'À venir' => $rdv->whereIn('status', ['pending', 'confirmed', 'postponed'])->where('starts_at', '>=', now()->toDateTimeString())->count(),
        'Annulés' => $rdv->where('status', 'cancelled')->count(),
     ];
        return response()
            ->view('mes_comptes_rendus.index', [
                'rapports' => $rapports, 'ordonnances' => $ordonnances, 'medecins' => $medecins,
                'infos' => $infos, 'parMois' => $parMois, 'totaux' => $totaux,
                'nonLues' => DB::table('notifications')->where('user_id', auth()->id())->whereNull('read_at')->count(),
            ])
            ->header('Cache-Control', 'no-store');
    }

    public function show(Request $request, int $appointment)
    {
        // RG8 : uniquement les comptes rendus de ce patient
        $rapport = $this->valides()->where('a.id', $appointment)->first();
        abort_unless($rapport, 403);

        foreach (['indication', 'technique', 'findings', 'conclusion'] as $champ) {
            $rapport->$champ = $rapport->$champ ? Crypt::decryptString($rapport->$champ) : '';
        }

        // RG9 : chaque accès est journalisé
        DB::table('audit_logs')->insert([
            'user_id' => auth()->id(), 'action' => 'record_view', 'resource_type' => 'patient',
            'resource_id' => $rapport->patient_id, 'ip_address' => $request->ip(), 'status' => 'success',
        ]);

        return response()
            ->view('mes_comptes_rendus.show', [
                'rapport' => $rapport,
                // Uniquement les fichiers d'une version validée
                'resultats' => DB::table('documents as doc')
                    ->join('reports as r', 'r.id', '=', 'doc.report_id')
                    ->where('r.appointment_id', $appointment)
                    ->where('r.status', 'validated')
                    ->where('doc.type', 'result')
                    ->orderBy('doc.id')->select('doc.id', 'doc.original_name')->get(),
            ])
            ->header('Cache-Control', 'no-store'); // pas de copie en cache d'une page médicale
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

    // Dernière version VALIDÉE de chaque examen du patient connecté (jamais un brouillon)
    private function valides()
    {
        abort_unless(auth()->user()->role === 'patient', 403);
        $patientId = DB::table('patients')->where('user_id', auth()->id())->value('id');
        abort_unless($patientId, 403);

        return DB::table('reports as r')
            ->join('appointments as a', 'a.id', '=', 'r.appointment_id')
            ->join('exam_types as e', 'e.id', '=', 'a.exam_type_id')
            ->where('a.patient_id', $patientId)
            ->where('r.status', 'validated')
            ->whereRaw("r.version = (select max(r2.version) from reports r2 where r2.appointment_id = r.appointment_id and r2.status = 'validated')")
            ->select('r.*', 'a.patient_id', 'a.starts_at', 'e.name as examen');
    }
}
