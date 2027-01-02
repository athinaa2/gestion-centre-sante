<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class CompteRenduController extends Controller
{
    private const CHAMPS = ['indication', 'technique', 'findings', 'conclusion'];

    // Liste des examens du médecin connecté
    public function index()
    {
        $doctorId = $this->doctorId();

        $examens = DB::table('appointments as a')
            ->join('patients as p', 'p.id', '=', 'a.patient_id')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->join('exam_types as e', 'e.id', '=', 'a.exam_type_id')
            ->where('a.doctor_id', $doctorId)
            ->whereIn('a.status', ['confirmed', 'completed'])
            ->orderByDesc('a.starts_at')
            ->select('a.id', 'a.starts_at', 'e.name as examen', 'u.first_name', 'u.last_name')
            ->selectSub(
                DB::table('reports')->select('status')->whereColumn('appointment_id', 'a.id')->orderByDesc('version')->limit(1),
                'statut'
            )
            ->paginate(10);

        return view('comptes_rendus.index', ['examens' => $examens]);
    }

    public function edit(Request $request, int $appointment)
    {
        $examen = $this->examen($appointment);
        $rapport = $this->dernier($appointment);

        if ($rapport) {
            foreach (self::CHAMPS as $champ) {
                $rapport->$champ = $rapport->$champ ? Crypt::decryptString($rapport->$champ) : '';
            }
        }

        $this->journal($request, 'record_view', $examen->patient_id);

        $piecesJointes = DB::table('documents')->where('appointment_id', $appointment)
            ->where('type', 'prescription')->orderBy('id')->get();

        $resultats = DB::table('documents')->where('appointment_id', $appointment)
            ->where('type', 'result')->orderBy('id')->get();

        // Colonne de droite : données saisies par le dossier patient (F3) et par l'infirmier
        $dossier = DB::table('medical_records')->where('patient_id', $examen->patient_id)->first();

        $constantes = DB::table('vitals')->where('patient_id', $examen->patient_id)
            ->where(fn ($q) => $q->where('appointment_id', $appointment)
                ->orWhereDate('measured_at', \Carbon\Carbon::parse($examen->starts_at)->toDateString()))
            ->orderByDesc('measured_at')->first();

        // RG8 : uniquement les examens de ce patient faits par CE médecin
        $precedents = DB::table('appointments as a')
            ->join('exam_types as e', 'e.id', '=', 'a.exam_type_id')
            ->where('a.patient_id', $examen->patient_id)
            ->where('a.doctor_id', $this->doctorId())
            ->where('a.id', '!=', $appointment)
            ->where('a.starts_at', '<', $examen->starts_at)
            ->whereIn('a.status', ['confirmed', 'completed'])
            ->orderByDesc('a.starts_at')->limit(5)
            ->select('a.id', 'a.starts_at', 'e.name as examen')->get();

        $salle = DB::table('appointments as a')->join('rooms as r', 'r.id', '=', 'a.room_id')
            ->where('a.id', $appointment)->value('r.name');

        return view('comptes_rendus.edit', [
            'examen' => $examen, 'rapport' => $rapport, 'piecesJointes' => $piecesJointes, 'resultats' => $resultats,
            'contreIndications' => $this->lisible($dossier->contraindications ?? null),
            'allergies' => $this->lisible($dossier->allergies ?? null),
            'constantes' => $constantes, 'precedents' => $precedents, 'salle' => $salle,
        ]);
    }

    // Enregistre le brouillon, ou valide et signe
    public function save(Request $request, int $appointment)
    {
        $examen = $this->examen($appointment);
        $valider = $request->input('action') === 'valider';

        $regle = [$valider ? 'required' : 'nullable', 'string', 'max:5000'];
       $donnees = $request->validate(
    array_fill_keys(self::CHAMPS, $regle),
    ['required' => 'Remplissez tous les champs avant de valider.']
);
        // Un modèle non rempli ne doit pas être signé
        if ($valider && str_contains(implode(' ', $donnees), '[à compléter]')) {
            return back()->withInput()->withErrors(['findings' => 'Remplacez les mentions « [à compléter] » avant de valider.']);
        }

        DB::transaction(function () use ($appointment, $donnees, $valider) {
            // Verrou : deux enregistrements simultanés passent l'un après l'autre
            DB::table('appointments')->where('id', $appointment)->lockForUpdate()->first();
            $rapport = $this->dernier($appointment);

            // RG10 : un compte rendu validé n'est plus modifiable
            abort_if($rapport?->status === 'validated', 403, 'Compte rendu déjà validé.');

            $valeurs = ['status' => $valider ? 'validated' : 'draft', 'validated_at' => $valider ? now() : null, 'updated_at' => now()];
            foreach (self::CHAMPS as $champ) {
                $valeurs[$champ] = filled($donnees[$champ] ?? null) ? Crypt::encryptString($donnees[$champ]) : null;
            }

            if ($rapport) {
                DB::table('reports')->where('id', $rapport->id)->update($valeurs);
            } else {
                DB::table('reports')->insert($valeurs + [
                    'appointment_id' => $appointment, 'doctor_id' => $this->doctorId(), 'version' => 1, 'created_at' => now(),
                ]);
            }
        });

        if ($valider) {
            $this->journal($request, 'report_validated', $examen->patient_id);
        }

        return back()->with('status', $valider ? 'Compte rendu validé et signé.' : 'Brouillon enregistré.');
    }

    // RG10 : corriger = créer une nouvelle version, l'ancienne est conservée
    public function corriger(int $appointment)
    {
        $this->examen($appointment);

        DB::transaction(function () use ($appointment) {
            DB::table('appointments')->where('id', $appointment)->lockForUpdate()->first();
            $rapport = $this->dernier($appointment);
            abort_unless($rapport?->status === 'validated', 403);

            $copie = (array) $rapport;
            unset($copie['id']);
            DB::table('reports')->insert(array_merge($copie, [
                'version' => $rapport->version + 1, 'status' => 'draft', 'validated_at' => null,
                'created_at' => now(), 'updated_at' => now(),
            ]));
        });

        return redirect()->route('comptes-rendus.edit', $appointment);
    }

    // Les champs du dossier sont chiffrés ; une valeur non chiffrée (données d'essai) est affichée telle quelle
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

    private function doctorId(): int
    {
        abort_unless(auth()->user()->role === 'doctor', 403);
        $id = DB::table('doctors')->where('user_id', auth()->id())->value('id');
        abort_unless($id, 403);

        return $id;
    }

    // Un médecin n'accède qu'à SES examens (sinon 403, même en changeant l'URL)
    private function examen(int $id): object
    {
        $examen = DB::table('appointments as a')
            ->join('patients as p', 'p.id', '=', 'a.patient_id')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->join('exam_types as e', 'e.id', '=', 'a.exam_type_id')
            ->where('a.id', $id)
            ->where('a.doctor_id', $this->doctorId())
            ->whereIn('a.status', ['confirmed', 'completed'])
            ->select('a.id', 'a.patient_id', 'a.starts_at', 'e.name as examen', 'u.first_name', 'u.last_name')
            ->first();

        abort_unless($examen, 403);

        return $examen;
    }

    private function dernier(int $appointment): ?object
    {
        return DB::table('reports')->where('appointment_id', $appointment)->orderByDesc('version')->first();
    }

    private function journal(Request $request, string $action, int $patientId): void
    {
        DB::table('audit_logs')->insert([
            'user_id' => auth()->id(), 'action' => $action, 'resource_type' => 'patient',
            'resource_id' => $patientId, 'ip_address' => $request->ip(), 'status' => 'success',
        ]);
    }
}
