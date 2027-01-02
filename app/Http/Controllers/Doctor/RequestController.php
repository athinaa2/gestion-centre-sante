<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\DecisionRequest;
use App\Http\Requests\HistoryFilterRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\ExamType;
use App\Services\BookingService;
use Illuminate\Support\Carbon;

class RequestController extends Controller
{
    public function index(HistoryFilterRequest $request)
    {
        $status = $request->query('status', 'pending');

        return view('doctor.requests', [
            'appointments' => $this->doctor()->appointments()->with(['examType', 'patient.user'])
                ->when(array_key_exists((string) $status, Appointment::STATUSES), fn ($q) => $q->where('status', $status))
                ->filtered($request->safe()->except('doctor_id'))->orderBy('starts_at')->paginate(10)->withQueryString(),
            'status' => $status,
            'filters' => $request->validated(),
            'exams' => ExamType::orderBy('name')->get(),
        ]);
    }

    public function update(DecisionRequest $request, Appointment $appointment, BookingService $booking)
    {
        $doctor = $this->doctor();
        abort_unless($appointment->doctor_id === $doctor->id, 403);
        abort_unless($appointment->status === 'pending', 403);

        $data = $request->validated();
        $exam = $appointment->examType;

        if ($data['decision'] === 'refuse') {
            $appointment->forceFill(['status' => 'refused', 'status_justification' => $data['justification']])->save();
            $booking->notify($appointment->patient->user_id, 'refusal', 'Demande refusée : '.$data['justification'], $appointment);

            return back()->with('success', 'Demande refusée.');
        }

        $start = $data['decision'] === 'postpone' ? Carbon::parse($data['starts_at']) : $appointment->starts_at;
        $end = $start->copy()->addMinutes($exam->duration_minutes);
        $room = $start->isFuture()
            ? $booking->freeRoom($doctor, $exam, $start, $end, $appointment->patient_id, $appointment->id)
            : null;

        if (! $room) {
            return back()->withErrors(['starts_at' => 'Créneau indisponible (médecin, patient, salle ou fermeture).']);
        }

        $postponed = $data['decision'] === 'postpone';
        $appointment->forceFill([
            'starts_at' => $start, 'ends_at' => $end, 'room_id' => $room,
            'status' => $postponed ? 'postponed' : 'confirmed',
            'status_justification' => $postponed ? $data['justification'] : null,
        ])->save();

        $when = $start->format('d/m/Y à H:i');
        $booking->notify($appointment->patient->user_id, $postponed ? 'postponement' : 'confirmation',
            $postponed ? "Nouvelle date proposée : $when." : "Votre {$exam->name} du $when est confirmé.", $appointment);

        return back()->with('success', $postponed ? 'Report proposé au patient.' : 'Rendez-vous confirmé.');
    }

    private function doctor(): Doctor
    {
        return Doctor::where('user_id', auth()->id())->firstOr(fn () => abort(403));
    }
}
