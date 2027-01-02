<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class PdfController extends Controller
{
    // Dernière version VALIDÉE uniquement : un brouillon n'est jamais téléchargeable
    public function compteRendu(Request $request, int $appointment)
    {
        $rapport = $this->autorise(
            DB::table('reports as r')
                ->join('appointments as a', 'a.id', '=', 'r.appointment_id')
                ->join('exam_types as e', 'e.id', '=', 'a.exam_type_id')
                ->where('a.id', $appointment)
                ->where('r.status', 'validated')
                ->orderByDesc('r.version'),
            'a.patient_id', 'a.doctor_id'
        )->select('r.*', 'a.patient_id', 'a.starts_at', 'e.name as examen')->first();

        abort_unless($rapport, 403);

        foreach (['indication', 'technique', 'findings', 'conclusion'] as $champ) {
            $rapport->$champ = $rapport->$champ ? Crypt::decryptString($rapport->$champ) : '';
        }

        return $this->telecharger($request, 'pdf.compte_rendu', [
            'rapport' => $rapport,
            'patient' => $this->nom('patients', $rapport->patient_id),
            'medecin' => $this->nom('doctors', $rapport->doctor_id),
            'signature' => $this->signature($rapport->doctor_id),
        ], $rapport->patient_id, "compte-rendu-{$appointment}.pdf");
    }

    public function ordonnance(Request $request, int $prescription)
    {
        $ordonnance = $this->autorise(
            DB::table('prescriptions')->where('id', $prescription), 'patient_id', 'doctor_id'
        )->first();

        abort_unless($ordonnance, 403);

        $ordonnance->comment = $ordonnance->comment ? Crypt::decryptString($ordonnance->comment) : null;
        $lignes = DB::table('prescription_lines')->where('prescription_id', $ordonnance->id)->orderBy('position')->get();

        return $this->telecharger($request, 'pdf.ordonnance', [
            'ordonnance' => $ordonnance,
            'lignes' => $lignes,
            'patient' => $this->nom('patients', $ordonnance->patient_id),
            'medecin' => $this->nom('doctors', $ordonnance->doctor_id),
            'signature' => $this->signature($ordonnance->doctor_id),
        ], $ordonnance->patient_id, "ordonnance-{$prescription}.pdf");
    }

    // RG8 : le patient voit les siens, le médecin ceux qu'il a rédigés ou réalisés
    private function autorise($requete, string $colonnePatient, string $colonneMedecin)
    {
        [$table, $colonne] = match (auth()->user()->role) {
            'patient' => ['patients', $colonnePatient],
            'doctor' => ['doctors', $colonneMedecin],
            default => abort(403),
        };

        $id = DB::table($table)->where('user_id', auth()->id())->value('id');
        abort_unless($id, 403);

        return $requete->where($colonne, $id);
    }

    private function nom(string $table, int $id): string
    {
        $u = DB::table("$table as t")->join('users as u', 'u.id', '=', 't.user_id')
            ->where('t.id', $id)->select('u.last_name', 'u.first_name')->first();

        return $u->last_name.' '.$u->first_name;
    }

    // Signature scannée du médecin, facultative : storage/app/private/signatures/{id du médecin}.jpg
    // Le fichier reste hors du dossier public. JPG : DomPDF n'a pas besoin de l'extension GD.
    private function signature(int $medecinId): ?string
    {
        $fichier = storage_path("app/private/signatures/{$medecinId}.jpg");

        return is_file($fichier) ? 'data:image/jpeg;base64,'.base64_encode(file_get_contents($fichier)) : null;
    }

    private function telecharger(Request $request, string $vue, array $donnees, int $patientId, string $fichier)
    {
        // RG9 : chaque téléchargement est journalisé
        DB::table('audit_logs')->insert([
            'user_id' => auth()->id(), 'action' => 'pdf_download', 'resource_type' => 'patient',
            'resource_id' => $patientId, 'ip_address' => $request->ip(), 'status' => 'success',
        ]);

        // « Générer le PDF » l'ouvre dans le navigateur, « Télécharger » l'enregistre : même document
        $pdf = Pdf::loadView($vue, $donnees)->setPaper('a4');
        $reponse = $request->boolean('apercu') ? $pdf->stream($fichier) : $pdf->download($fichier);
        $reponse->headers->set('Cache-Control', 'no-store, private');

        return $reponse;
    }
}
