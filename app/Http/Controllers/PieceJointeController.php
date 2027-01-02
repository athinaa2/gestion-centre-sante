<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PieceJointeController extends Controller
{
    private const STATUTS = ['pending', 'confirmed', 'postponed', 'completed'];

    // Patient : ses rendez-vous et les ordonnances déjà jointes
    public function index()
    {
        $patientId = $this->patientId();

        $rendezVous = DB::table('appointments as a')
            ->join('exam_types as e', 'e.id', '=', 'a.exam_type_id')
            ->where('a.patient_id', $patientId)
            ->whereIn('a.status', self::STATUTS)
            ->orderByDesc('a.starts_at')
            ->select('a.id', 'a.starts_at', 'e.name as examen')
            ->get();

        $documents = DB::table('documents')
            ->where('type', 'prescription')
            ->whereIn('appointment_id', $rendezVous->pluck('id'))
            ->orderBy('id')->get()->groupBy('appointment_id');

        return view('pieces_jointes.index', ['rendezVous' => $rendezVous, 'documents' => $documents]);
    }

    public function store(Request $request, int $appointment)
    {
        // RG8 : uniquement SON rendez-vous
        $rendezVous = DB::table('appointments')
            ->where('id', $appointment)
            ->where('patient_id', $this->patientId())
            ->whereIn('status', self::STATUTS)
            ->first();
        abort_unless($rendezVous, 403);

        $request->validate(
            ['fichier' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']],
            [
                'fichier.required' => 'Choisissez un fichier.',
                'fichier.mimes' => 'Le fichier doit être un PDF, un JPG ou un PNG.',
                'fichier.max' => 'Le fichier ne doit pas dépasser 5 Mo.',
                'fichier.uploaded' => 'Le fichier n’a pas pu être envoyé (il est peut-être trop gros).',
            ]
        );

        $fichier = $request->file('fichier');

        // Disque « local » = storage/app/private : jamais accessible par une adresse publique
        $chemin = $fichier->store('prescriptions', 'local');

        DB::table('documents')->insert([
            'owner_user_id' => auth()->id(), 'appointment_id' => $appointment, 'type' => 'prescription',
            'original_name' => mb_substr($fichier->getClientOriginalName(), -255),
            'stored_path' => $chemin, 'mime_type' => $fichier->getMimeType(),
            'size_bytes' => $fichier->getSize(), 'created_at' => now(),
        ]);
        $this->journal($request, 'document_upload', $rendezVous->patient_id);

        return back()->with('status', 'Ordonnance envoyée.');
    }

    // Le patient du rendez-vous, ou son médecin
    public function download(Request $request, int $document)
    {
        $role = auth()->user()->role;
        abort_unless(in_array($role, ['patient', 'doctor'], true), 403);

        $doc = DB::table('documents as doc')
            ->join('appointments as a', 'a.id', '=', 'doc.appointment_id')
            ->join($role === 'patient' ? 'patients as moi' : 'doctors as moi', 'moi.id', '=', $role === 'patient' ? 'a.patient_id' : 'a.doctor_id')
            ->where('doc.id', $document)
            ->where('doc.type', 'prescription')
            ->where('moi.user_id', auth()->id())
            ->select('doc.*', 'a.patient_id')
            ->first();

        abort_unless($doc, 403);
        abort_unless(Storage::disk('local')->exists($doc->stored_path), 404);
        $this->journal($request, 'document_download', $doc->patient_id);

        return Storage::disk('local')->download($doc->stored_path, $doc->original_name, [
            'Cache-Control' => 'no-store, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function patientId(): int
    {
        abort_unless(auth()->user()->role === 'patient', 403);
        $id = DB::table('patients')->where('user_id', auth()->id())->value('id');
        abort_unless($id, 403);

        return $id;
    }

    private function journal(Request $request, string $action, int $patientId): void
    {
        DB::table('audit_logs')->insert([
            'user_id' => auth()->id(), 'action' => $action, 'resource_type' => 'patient',
            'resource_id' => $patientId, 'ip_address' => $request->ip(), 'status' => 'success',
        ]);
    }
}
