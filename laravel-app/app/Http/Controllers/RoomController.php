<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Room;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    /**
     * Accueil : hero + hôtels de la chaîne + grille des chambres.
     */
    public function home(): View
    {
        return view('home', [
            'hotels' => Hotel::active()->withCount('rooms')->get(),
            'rooms' => Room::active()->with('hotel')->orderBy('base_price')->get(),
        ]);
    }

    /**
     * Page réservation : formulaire de recherche + résultats filtrés.
     * Filtres : hôtel, dates (disponibilité), type, capacité, prix max.
     */
    public function search(Request $request): View
    {
        $filters = $request->validate([
            'hotel' => ['nullable', 'integer', 'exists:hotels,id'],
            'check_in' => ['nullable', 'date_format:Y-m-d'],
            'check_out' => ['nullable', 'date_format:Y-m-d', 'after:check_in', 'required_with:check_in'],
            'type' => ['nullable', 'in:simple,double,suite'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:10'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $query = Room::active()->with('hotel')->orderBy('base_price');

        if (!empty($filters['hotel'])) {
            $query->where('hotel_id', $filters['hotel']);
        }
        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }
        if (!empty($filters['capacity'])) {
            $query->where('capacity', '>=', $filters['capacity']);
        }
        if (!empty($filters['max_price'])) {
            $query->where('base_price', '<=', $filters['max_price']);
        }
        // Disponibilité : exclut les chambres réservées sur [check_in, check_out)
        if (!empty($filters['check_in']) && !empty($filters['check_out'])) {
            $query->availableBetween($filters['check_in'], $filters['check_out']);
        }

        return view('reservation', [
            'rooms' => $query->get(),
            'filters' => $filters,
            'hotels' => Hotel::active()->orderBy('name')->get(),
        ]);
    }

    /**
     * Page détails : galerie, équipements, et devis saisonnier
     * si des dates sont fournies (check_in / check_out en query string).
     */
    public function show(Request $request, Room $room, PricingService $pricing): View
    {
        abort_unless($room->is_active, 404);

        $dates = $request->validate([
            'check_in' => ['nullable', 'date_format:Y-m-d'],
            'check_out' => ['nullable', 'date_format:Y-m-d', 'after:check_in', 'required_with:check_in'],
            'guests' => ['nullable', 'integer', 'min:1'],
        ]);

        $quote = null;
        $available = null;
        if (!empty($dates['check_in']) && !empty($dates['check_out'])) {
            // Devis dynamique AVANT confirmation (prorata saisonnier)
            $quote = $pricing->quote($room->base_price, $dates['check_in'], $dates['check_out']);
            $available = $room->isAvailableBetween($dates['check_in'], $dates['check_out']);
        }

        return view('rooms.show', [
            'room' => $room->load('images', 'hotel'),
            'quote' => $quote,
            'available' => $available,
            'dates' => $dates,
        ]);
    }
}
