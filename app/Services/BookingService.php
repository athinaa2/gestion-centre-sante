<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\ClosurePeriod;
use App\Models\Doctor;
use App\Models\ExamType;
use App\Models\Notification;
use App\Models\Room;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public static function setting(string $key, int $default): int
    {
        return (int) (DB::table('settings')->where('setting_key', $key)->value('value') ?? $default);
    }

    /** Créneaux d'un jour : la durée vient de l'examen (RG2). room_id null = indisponible. */
    public function slots(Doctor $doctor, ExamType $exam, CarbonInterface $date, ?int $patientId = null): array
    {
        // RG7 : le médecin ne réalise que les examens de sa spécialité.
        if (! $exam->is_active || $doctor->specialty_id !== $exam->specialty_id || ! $doctor->user->is_active) {
            return [];
        }

        // RG4 : délais minimum et maximum.
        $min = now()->addHours(self::setting('booking_min_hours', 24));
        $max = now()->addDays(self::setting('booking_max_days', 90));
        $slots = [];

        foreach ($doctor->availabilities()->where('weekday', $date->dayOfWeekIso)->orderBy('start_time')->get() as $hours) {
            $start = Carbon::parse($date->format('Y-m-d').' '.$hours->start_time);
            $limit = Carbon::parse($date->format('Y-m-d').' '.$hours->end_time);

            while ($start->copy()->addMinutes($exam->duration_minutes) <= $limit) {
                $end = $start->copy()->addMinutes($exam->duration_minutes);

                if ($start >= $min && $start <= $max) {
                    $slots[] = [
                        'start' => $start->copy(),
                        'room_id' => $this->freeRoom($doctor, $exam, $start, $end, $patientId),
                    ];
                }

                $start = $end;
            }
        }

        return $slots;
    }

    /** Salle libre pour ce créneau, ou null si le médecin, le patient ou les salles sont pris (RG1, RG2, RG3). */
    public function freeRoom(Doctor $doctor, ExamType $exam, CarbonInterface $start, CarbonInterface $end, ?int $patientId = null, ?int $ignoreId = null): ?int
    {
        $overlap = fn ($query) => $query->where('starts_at', '<', $end)->where('ends_at', '>', $start);
        $booked = fn () => $overlap(Appointment::whereIn('status', ['pending', 'confirmed'])
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId)));

        $busy = $overlap($doctor->unavailabilities())->exists()
            || $overlap(ClosurePeriod::whereNull('room_id'))->exists()
            || $booked()->where('doctor_id', $doctor->id)->exists()
            || ($patientId && $booked()->where('patient_id', $patientId)->exists());

        if ($busy) {
            return null;
        }

        return Room::where('device_type', $exam->device_type)
            ->where('status', 'active')
            ->whereNotIn('id', $booked()->pluck('room_id'))
            ->whereNotIn('id', $overlap(ClosurePeriod::whereNotNull('room_id'))->pluck('room_id'))
            ->orderBy('id')
            ->value('id');
    }

    public function notify(int $userId, string $type, string $message, Appointment $appointment): void
    {
        Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'message' => mb_substr($message, 0, 255),
            'appointment_id' => $appointment->id,
        ]);
    }
}
