<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class OrdonnanceController extends Controller
{
    // Page « Ordonnances » du menu : la liste des examens, comme pour les comptes rendus
    public function index()
    {
        abort_unless(auth()->user()->role === 'doctor', 403);

        $examens = DB::table('appointments as a')
            ->join('doctors as d', 'd.id', '=', 'a.doctor_id')
            ->join('patients as p', 'p.id', '=', 'a.patient_id')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->join('exam_types as e', 'e.id', '=', 'a.exam_type_id')
            ->where('d.user_id', auth()->id())
            ->whereIn('a.status', ['confirmed', 'completed'])
            ->orderByDesc('a.starts_at')
            ->select('a.id', 'a.starts_at', 'e.name as examen', 'u.first_name', 'u.last_name')
            ->selectSub(
                DB::table('prescriptions')->selectRaw('count(*)')->whereColumn('appointment_id', 'a.id'),
                'nombre'
            )
            ->paginate(10);

        return view('ordonnances.index', ['examens' => $examens]);
    }

    // Médecin : formulaire et ordonnances déjà créées pour cet examen
    public function create(Request $request, int $appointment)
    {
        $examen = $this->examen($appointment);
        $ordonnances = $this->avecLignes(
            DB::table('prescriptions')->where('appointment_id', $appointment)->orderByDesc('id')->get()
        );
        $this->journal($request, 'record_view', $examen->patient_id);

        // Liste déroulante : un choix par patient (son examen le plus récent), plus l'examen affiché
        $patients = $this->examens()->unique('patient_id')
            ->map(fn ($e) => $e->patient_id === $examen->patient_id ? (object) array_merge((array) $e, ['id' => $examen->id]) : $e);

        return view('ordonnances.create', ['examen' => $examen, 'ordonnances' => $ordonnances, 'patients' => $patients]);
    }

    public function store(Request $request, int $appointment)
    {
        $examen = $this->examen($appointment);

        $donnees = $request->validate([
            'type' => ['required', 'string', 'max:80'],
            'lignes' => ['required', 'string', 'max:3000'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        // Une ligne du texte = une ligne de l'ordonnance
        $lignes = array_values(array_filter(array_map('trim', preg_split('/\R/u', $donnees['lignes'])), 'strlen'));
        $request->merge(['lignes_liste' => $lignes]);
        $request->validate([
            'lignes_liste' => ['required', 'array', 'max:20'],
            'lignes_liste.*' => ['string', 'max:255'],
        ], ['lignes_liste.*.max' => 'Chaque ligne est limitée à 255 caractères.']);

        DB::transaction(function () use ($examen, $donnees, $lignes) {
            $id = DB::table('prescriptions')->insertGetId([
                'patient_id' => $examen->patient_id, 'doctor_id' => $examen->doctor_id,
                'appointment_id' => $examen->id, 'type' => $donnees['type'],
                'comment' => filled($donnees['comment'] ?? null) ? Crypt::encryptString($donnees['comment']) : null,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($lignes as $i => $contenu) {
                DB::table('prescription_lines')->insert(['prescription_id' => $id, 'position' => $i + 1, 'content' => $contenu]);
            }
        });

        return back()->with('status', 'Ordonnance enregistrée.');
    }

    // Patient : ses ordonnances uniquement (RG8)
    public function mine(Request $request)
    {
        abort_unless(auth()->user()->role === 'patient', 403);
        $patientId = DB::table('patients')->where('user_id', auth()->id())->value('id');
        abort_unless($patientId, 403);

        $ordonnances = $this->avecLignes(
            DB::table('prescriptions')->where('patient_id', $patientId)->orderByDesc('id')->get()
        );
        $this->journal($request, 'record_view', $patientId);

        return response()
            ->view('ordonnances.mine', ['ordonnances' => $ordonnances])
            ->header('Cache-Control', 'no-store');
    }

    // Examens de CE médecin (RG8)
    private function examens()
    {
        abort_unless(auth()->user()->role === 'doctor', 403);

        return DB::table('appointments as a')
            ->join('doctors as d', 'd.id', '=', 'a.doctor_id')
            ->join('patients as p', 'p.id', '=', 'a.patient_id')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->where('d.user_id', auth()->id())
            ->whereIn('a.status', ['confirmed', 'completed'])
            ->orderByDesc('a.starts_at')
            ->select('a.id', 'a.patient_id', 'u.first_name', 'u.last_name')
            ->get();
    }

    // Un médecin n'accède qu'à SES examens
    private function examen(int $id): object
    {
        abort_unless(auth()->user()->role === 'doctor', 403);

        $examen = DB::table('appointments as a')
            ->join('doctors as d', 'd.id', '=', 'a.doctor_id')
            ->join('patients as p', 'p.id', '=', 'a.patient_id')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->where('a.id', $id)
            ->where('d.user_id', auth()->id())
            ->whereIn('a.status', ['confirmed', 'completed'])
            ->select('a.id', 'a.patient_id', 'a.doctor_id', 'u.first_name', 'u.last_name')
            ->first();

        abort_unless($examen, 403);

        return $examen;
    }

    private function avecLignes($ordonnances)
    {
        $lignes = DB::table('prescription_lines')
            ->whereIn('prescription_id', $ordonnances->pluck('id'))
            ->orderBy('position')->get()->groupBy('prescription_id');

        return $ordonnances->each(function ($o) use ($lignes) {
            $o->lignes = $lignes->get($o->id, collect());
            $o->comment = $o->comment ? Crypt::decryptString($o->comment) : null;
        });
    }

    private function journal(Request $request, string $action, int $patientId): void
    {
        DB::table('audit_logs')->insert([
            'user_id' => auth()->id(), 'action' => $action, 'resource_type' => 'patient',
            'resource_id' => $patientId, 'ip_address' => $request->ip(), 'status' => 'success',
        ]);
    }
}
