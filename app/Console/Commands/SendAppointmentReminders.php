<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Models\Notification;
use App\Services\BookingService;
use Illuminate\Console\Command;

class SendAppointmentReminders extends Command
{
    protected $signature = 'rendezvous:rappels';

    protected $description = 'Notifie les patients dont le rendez-vous confirmé a lieu demain';

    public function handle(BookingService $booking): int
    {
        $sent = 0;

        Appointment::with(['patient', 'examType'])
            ->where('status', 'confirmed')
            ->whereDate('starts_at', now()->addDay()->toDateString())
            // Un seul rappel par rendez-vous.
            ->whereNotIn('id', Notification::where('type', 'reminder')->whereNotNull('appointment_id')->select('appointment_id'))
            ->get()
            ->each(function (Appointment $appointment) use ($booking, &$sent) {
                $booking->notify($appointment->patient->user_id, 'reminder',
                    "Rappel : votre {$appointment->examType->name} a lieu demain à {$appointment->starts_at->format('H:i')}.", $appointment);
                $sent++;
            });

        $this->info("Rappels envoyés : $sent");

        return self::SUCCESS;
    }
}
