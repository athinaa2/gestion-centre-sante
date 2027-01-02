<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\ScheduleRequest;
use App\Http\Requests\Doctor\UnavailabilityRequest;
use App\Models\Doctor;
use App\Models\DoctorUnavailability;
use Illuminate\Support\Facades\DB;

class PlanningController extends Controller
{
    public function index()
    {
        $doctor = $this->doctor();

        return view('doctor.planning', [
            'hours' => $doctor->availabilities()->get()->keyBy('weekday'),
            'periods' => $doctor->unavailabilities()->where('ends_at', '>=', now())->orderBy('starts_at')->get(),
        ]);
    }

    public function update(ScheduleRequest $request)
    {
        $doctor = $this->doctor();

        DB::transaction(function () use ($doctor, $request) {
            $doctor->availabilities()->delete();

            foreach ($request->validated('days') as $weekday => $day) {
                if (! empty($day['open'])) {
                    $doctor->availabilities()->create([
                        'weekday' => $weekday,
                        'start_time' => $day['start'],
                        'end_time' => $day['end'],
                    ]);
                }
            }
        });

        return to_route('doctor.planning')->with('success', 'Planning enregistré.');
    }

    public function store(UnavailabilityRequest $request)
    {
        $period = $this->doctor()->unavailabilities()->create($request->validated());

        $affected = $this->doctor()->appointments()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('starts_at', '<', $period->ends_at)
            ->where('ends_at', '>', $period->starts_at)
            ->count();

        return to_route('doctor.planning')->with('success', $affected
            ? "Période ajoutée. Rendez-vous concernés à reporter : $affected."
            : 'Période ajoutée.');
    }

    public function destroy(DoctorUnavailability $unavailability)
    {
        // Un médecin ne supprime que ses propres périodes.
        abort_unless($unavailability->doctor_id === $this->doctor()->id, 403);

        $unavailability->delete();

        return to_route('doctor.planning')->with('success', 'Période supprimée.');
    }

    private function doctor(): Doctor
    {
        return Doctor::where('user_id', auth()->id())->firstOr(fn () => abort(403));
    }
}
