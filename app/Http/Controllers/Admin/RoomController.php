<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoomRequest;
use App\Models\Room;
use App\Models\Service;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    public function index()
    {
        return view('admin.rooms.index', ['items' => Room::orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return $this->form(new Room);
    }

    public function store(RoomRequest $request)
    {
        Room::create($request->validated());

        return to_route('admin.rooms.index')->with('success', 'Salle ajoutée.');
    }

    public function edit(Room $room)
    {
        return $this->form($room);
    }

    public function update(RoomRequest $request, Room $room)
    {
        $room->update($request->validated());

        return to_route('admin.rooms.index')->with('success', 'Salle modifiée.');
    }

    public function destroy(Room $room)
    {
        if ($room->appointments()->exists() || DB::table('closure_periods')->where('room_id', $room->id)->exists()) {
            return back()->withErrors(['name' => 'Salle liée à un rendez-vous ou à une fermeture : mettez-la plutôt hors service.']);
        }

        $room->delete();

        return to_route('admin.rooms.index')->with('success', 'Salle supprimée.');
    }

    private function form(Room $room)
    {
        return view('admin.rooms.form', [
            'room' => $room,
            'services' => Service::orderBy('name')->get(),
        ]);
    }
}
