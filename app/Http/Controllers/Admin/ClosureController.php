<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClosureRequest;
use App\Models\Appointment;
use App\Models\ClosurePeriod;
use App\Models\Room;

class ClosureController extends Controller
{
    public function index()
    {
        return view('admin.closures.index', [
            'closures' => ClosurePeriod::with('room')->where('ends_at', '>=', now())->orderBy('starts_at')->get(),
            'rooms' => Room::orderBy('name')->get(),
        ]);
    }

    public function store(ClosureRequest $request)
    {
        $closure = ClosurePeriod::create($request->validated());

        $affected = Appointment::whereIn('status', ['pending', 'confirmed'])
            ->where('starts_at', '<', $closure->ends_at)
            ->where('ends_at', '>', $closure->starts_at)
            ->when($closure->room_id, fn ($query, $room) => $query->where('room_id', $room))
            ->count();

        return to_route('admin.closures')->with('success', $affected
            ? "Période ajoutée. Rendez-vous concernés à reporter : $affected."
            : 'Période ajoutée.');
    }

    public function destroy(ClosurePeriod $closure)
    {
        $closure->delete();

        return to_route('admin.closures')->with('success', 'Période supprimée.');
    }
}
