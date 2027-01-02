<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ResultatController extends Controller
{
    // Médecin : ajoute un fichier à SON compte rendu, tant qu'il est en brouillon (RG10)
    public function store(Request $request, int $appointment)
    {
        abort_unless(auth()->user()->role === 'doctor', 403);

        $examen = DB::table('appointments as a')
            ->join('doctors as d', 'd.id', '=', 'a.doctor_id')
            ->where('a.id', $appointment)
            ->where('d.user_id', auth()->id())
            ->whereIn('a.status', ['confirmed', 'completed'])
            ->select('a.id', 'a.patient_id')->first();
        abort_unless($examen, 403);

        $request->validate(
            ['fichier' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240']],
            [
                'fichier.required' => 'Choisissez un fichier.',
                'fichier.mimes' => 'Le fichier doit être un PDF, un JPG ou un PNG.',
                'fichier.max' => 'Le fichier ne doit pas dépasser 10 Mo.',
                'fichier.uploaded' => 'Le fichier n’a pas pu être envoyé (il est peut-être trop gros).',
            ]
        );

        $rapport = DB::table('reports')->where('appointment_id', $appointment)->orderByDesc('version')->first();
        abort_unless($rapport?->status === 'draft', 403, 'Enregistrez d’abord un brouillon.');

        $fichier = $request->file('fichier');

        DB::table('documents')->insert([
            'owner_user_id' => auth()->id(), 'appointment_id' => $appointment, 'report_id' => $rapport->id,
            'type' => 'result', 'original_name' => mb_substr($fichier->getClientOriginalName(), -255),
            'stored_path' => $fichier->store('resultats', 'local'), 'mime_type' => $fichier->getMimeType(),
            'size_bytes' => $fichier->getSize(), 'created_at' => now(),
        ]);
        $this->journal($request, 'document_upload', $examen->patient_id);

        return back()->with('status', 'Fichier de résultat ajouté.');
    }

    // Le médecin de l'examen, ou le patient si le compte rendu du fichier est validé
    public function download(Request $request, int $document)
    {
        $role = auth()->user()->role;
        abort_unless(in_array($role, ['patient', 'doctor'], true), 403);

        $requete = DB::table('documents as doc')
            ->join('reports as r', 'r.id', '=', 'doc.report_id')
            ->join('appointments as a', 'a.id', '=', 'r.appointment_id')
            ->where('doc.id', $document)
            ->where('doc.type', 'result');

        if ($role === 'patient') {
            $requete->join('patients as moi', 'moi.id', '=', 'a.patient_id')->where('r.status', 'validated');
        } else {
            $requete->join('doctors as moi', 'moi.id', '=', 'a.doctor_id');
        }

        $doc = $requete->where('moi.user_id', auth()->id())->select('doc.*', 'a.patient_id')->first();

        abort_unless($doc, 403);
        abort_unless(Storage::disk('local')->exists($doc->stored_path), 404);
        $this->journal($request, 'document_download', $doc->patient_id);

        return Storage::disk('local')->download($doc->stored_path, $doc->original_name, [
            'Cache-Control' => 'no-store, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function journal(Request $request, string $action, int $patientId): void
    {
        DB::table('audit_logs')->insert([
            'user_id' => auth()->id(), 'action' => $action, 'resource_type' => 'patient',
            'resource_id' => $patientId, 'ip_address' => $request->ip(), 'status' => 'success',
        ]);
    }
}
