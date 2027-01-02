<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\HistoryFilterRequest;
use App\Http\Requests\Patient\AppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\ExamType;
use App\Models\Patient;
use App\Models\Room;
use App\Services\BookingService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    public function __construct(private BookingService $booking) {}

    public function index(HistoryFilterRequest $request)
    {
        $status = $request->query('status');

        return view('patient.appointments.index', [
            'appointments' => $this->patient()->appointments()->with(['examType', 'doctor.user'])
                ->when(array_key_exists((string) $status, Appointment::STATUSES), fn ($q) => $q->where('status', $status))
                ->filtered($request->validated())->orderByDesc('starts_at')->paginate(10)->withQueryString(),
            'status' => $status,
            'filters' => $request->validated(),
            'exams' => ExamType::orderBy('name')->get(),
            'doctors' => Doctor::with('user')->get()->sortBy('name'),
            'hours' => BookingService::setting('cancellation_hours', 24),
        ]);
    }

    public function create(Request $request)
    {
        $patient = $this->patient();
        $data = $request->validate([
            'exam_type_id' => ['nullable', 'integer'],
            'doctor_id' => ['nullable', 'integer'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $exam = ExamType::where('is_active', true)->find($data['exam_type_id'] ?? null);
        $doctors = Doctor::with('user', 'specialty')
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->when($exam, fn ($q) => $q->where('specialty_id', $exam->specialty_id))
            ->get()->sortBy('name');
        $doctor = $doctors->firstWhere('id', $data['doctor_id'] ?? null);
        $date = $data['date'] ?? null;

        return view('patient.appointments.create', [
            'exams' => ExamType::where('is_active', true)->orderBy('name')->get(),
            'doctors' => $doctors,
            'exam' => $exam,
            'doctor' => $doctor,
            'date' => $date,
            'slots' => $exam && $doctor && $date
                ? $this->booking->slots($doctor, $exam, Carbon::parse($date), $patient->id)
                : null,
        ]);
    }

    public function store(AppointmentRequest $request)
    {
        $patient = $this->patient();
        $data = $request->validated();
        $start = Carbon::createFromFormat('Y-m-d H:i', $data['starts_at'])->startOfMinute();

        try {
            DB::transaction(function () use ($data, $start, $patient) {
                // Verrous : deux demandes simultanées ne prennent pas le même créneau.
                $doctor = Doctor::with('user')->lockForUpdate()->findOrFail($data['doctor_id']);
                $exam = ExamType::findOrFail($data['exam_type_id']);
                Room::where('device_type', $exam->device_type)->lockForUpdate()->get();

                $slot = collect($this->booking->slots($doctor, $exam, $start, $patient->id))
                    ->first(fn ($s) => $s['start']->equalTo($start) && $s['room_id']);

                if (! $slot) {
                    $this->unavailable();
                }

                $appointment = new Appointment($data);
                $appointment->forceFill([
                    'patient_id' => $patient->id,
                    'room_id' => $slot['room_id'],
                    'starts_at' => $start,
                    'ends_at' => $start->copy()->addMinutes($exam->duration_minutes),
                    'status' => 'pending',
                ])->save();

                $when = $start->format('d/m/Y à H:i');
                $this->booking->notify($patient->user_id, 'request', "Demande de {$exam->name} du $when envoyée.", $appointment);
                $this->booking->notify($doctor->user_id, 'request', "Nouvelle demande de {$exam->name} pour le $when.", $appointment);
            }, 3);
        } catch (QueryException $e) {
            // Refus du trigger de la base (SQLSTATE 45000).
            if ($e->getCode() !== '45000') {
                throw $e;
            }
            $this->unavailable();
        }

        return to_route('patient.appointments.index')->with('success', 'Demande envoyée. Le radiologue doit la confirmer.');
    }

    public function cancel(Appointment $appointment)
    {
        $patient = $this->own($appointment);

        if (! $appointment->isCancellable(BookingService::setting('cancellation_hours', 24))) {
            return back()->withErrors(['appointment' => 'Annulation impossible : contactez le centre.']);
        }

        $appointment->forceFill(['status' => 'cancelled'])->save();

        $when = $appointment->starts_at->format('d/m/Y à H:i');
        $this->booking->notify($patient->user_id, 'cancellation', "Votre rendez-vous du $when est annulé.", $appointment);
        $this->booking->notify($appointment->doctor->user_id, 'cancellation', "Rendez-vous du $when annulé par le patient.", $appointment);

        return back()->with('success', 'Rendez-vous annulé.');
    }

    /** Le patient accepte la nouvelle date proposée par le médecin. */
    public function accept(Appointment $appointment)
    {
        $patient = $this->own($appointment);
        abort_unless($appointment->status === 'postponed', 403);

        $free = $appointment->starts_at->isFuture() && $this->booking->freeRoom(
            $appointment->doctor, $appointment->examType,
            $appointment->starts_at, $appointment->ends_at, $patient->id, $appointment->id);

        if (! $free) {
            return back()->withErrors(['appointment' => 'Ce créneau n’est plus libre : annulez et faites une nouvelle demande.']);
        }

        $appointment->forceFill(['status' => 'confirmed', 'room_id' => $free])->save();
        $this->booking->notify($appointment->doctor->user_id, 'confirmation',
            'Report accepté : '.$appointment->starts_at->format('d/m/Y à H:i').'.', $appointment);

        return back()->with('success', 'Nouvelle date confirmée.');
    }

    // Un patient n'agit que sur ses rendez-vous (RG8).
    private function own(Appointment $appointment): Patient
    {
        $patient = $this->patient();
        abort_unless($appointment->patient_id === $patient->id, 403);

        return $patient;
    }

    private function patient(): Patient
    {
        return Patient::where('user_id', auth()->id())->firstOr(fn () => abort(403));
    }

    private function unavailable(): never
    {
        throw ValidationException::withMessages(['starts_at' => 'Ce créneau n’est plus disponible.']);
    }
}
