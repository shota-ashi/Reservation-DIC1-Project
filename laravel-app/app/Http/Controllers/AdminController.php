<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Season;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API d'administration (JSON) — middleware 'auth' + 'admin'.
 * Équivalent de l'ancien api/admin.php :
 * gestion des chambres, des saisons, consultation de toutes les réservations.
 */
class AdminController extends Controller
{
    /** GET /api/admin/bookings — toutes les réservations */
    public function bookings(): JsonResponse
    {
        $bookings = Booking::with(['user:id,first_name,last_name,email', 'room:id,name,room_number'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['count' => $bookings->count(), 'bookings' => $bookings]);
    }

    /* ---------------- CHAMBRES ---------------- */

    private function roomRules(): array
    {
        return [
            'hotel_id' => ['required', 'integer', 'exists:hotels,id'],
            'room_number' => ['required', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:simple,double,suite'],
            'capacity' => ['required', 'integer', 'min:1'],
            'base_price' => ['required', 'numeric', 'gt:0'],
            'description' => ['nullable', 'string'],
            'amenities' => ['nullable', 'string', 'max:500'],
            'image_url' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** POST /api/admin/rooms */
    public function storeRoom(Request $request): JsonResponse
    {
        $data = $request->validate([...$this->roomRules(), 'room_number' => ['required', 'string', 'max:10', 'unique:rooms,room_number']]);

        $room = Room::create($data);

        return response()->json(['id' => $room->id], 201);
    }

    /** PUT /api/admin/rooms/{room} */
    public function updateRoom(Request $request, Room $room): JsonResponse
    {
        $data = $request->validate($this->roomRules());
        $room->update($data);

        return response()->json(['id' => $room->id, 'updated' => true]);
    }

    /** DELETE /api/admin/rooms/{room} — soft delete (préserve l'historique) */
    public function destroyRoom(Room $room): JsonResponse
    {
        $room->update(['is_active' => false]);

        return response()->json(['id' => $room->id, 'deleted' => true]);
    }

    /* ---------------- SAISONS TARIFAIRES ---------------- */

    /** GET /api/admin/seasons */
    public function seasons(): JsonResponse
    {
        return response()->json(['seasons' => Season::orderBy('start_date')->get()]);
    }

    /** POST /api/admin/seasons */
    public function storeSeason(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'multiplier' => ['required', 'numeric', 'gt:0'],
        ]);

        $season = Season::create($data);

        return response()->json(['id' => $season->id], 201);
    }

    /** DELETE /api/admin/seasons/{season} */
    public function destroySeason(Season $season): JsonResponse
    {
        $season->delete();

        return response()->json(['id' => $season->id, 'deleted' => true]);
    }
}
