<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomInspection;
use Illuminate\Http\Request;

/**
 * Replaces room-control.js (which used localStorage). The status is now stored
 * in the database. NOTE: it only records status - it does not drive real
 * doors or air-conditioners (that needs hardware + an API).
 */
class RoomController extends Controller
{
    public const CHECKS = [
        'lights'    => ['Lights', 'Working and switched off when not needed'],
        'furniture' => ['Tables and chairs', 'Clean and arranged properly'],
        'ac'        => ['Air conditioning', 'Working and set appropriately'],
        'doors'     => ['Doors and windows', 'Secure before leaving'],
    ];

    public function index(Request $request)
    {
        $rooms = Room::orderBy('code')->get();
        $selected = $rooms->firstWhere('id', $request->integer('room')) ?? $rooms->first();

        $inspection = $selected
            ? RoomInspection::where('room_id', $selected->id)->whereDate('created_at', today())->latest()->first()
            : null;

        return view('admin.rooms.index', [
            'rooms' => $rooms,
            'selected' => $selected,
            'inspection' => $inspection,
            'checks' => self::CHECKS,
            'openCount' => $rooms->where('is_open', true)->count(),
            'acCount' => $rooms->where('ac_on', true)->count(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:rooms,code'],
            'floor' => ['nullable', 'string', 'max:50'],
            'seats' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        $room = Room::create($data);

        return redirect()->route('admin.rooms.index', ['room' => $room->id])->with('success', 'Room added.');
    }

    public function toggle(Room $room, string $what)
    {
        $field = $what === 'door' ? 'is_open' : 'ac_on';
        $room->update([$field => !$room->{$field}]);

        return redirect()->route('admin.rooms.index', ['room' => $room->id]);
    }

    public function inspect(Request $request, Room $room)
    {
        $request->validate(['note' => ['nullable', 'string', 'max:500']]);

        $checks = [];
        foreach (array_keys(self::CHECKS) as $key) {
            $checks[$key] = $request->boolean("checks.$key");
        }

        RoomInspection::create([
            'room_id' => $room->id,
            'user_id' => $request->user()->id,
            'checks' => $checks,
            'note' => $request->input('note'),
        ]);

        return redirect()->route('admin.rooms.index', ['room' => $room->id])->with('success', 'Inspection saved.');
    }
}
