<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\PricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Réservations du client connecté (middleware 'auth' sur toutes les routes).
 */
class BookingController extends Controller
{
    /** Historique : GET /mes-reservations */
    public function index(Request $request): View
    {
        return view('bookings.index', [
            'bookings' => $request->user()
                ->bookings()
                ->with('room.hotel')
                ->orderByDesc('check_in')
                ->get(),
        ]);
    }

    /**
     * Créer une réservation : POST /reservations
     * Le prix total est TOUJOURS recalculé côté serveur.
     */
    public function store(Request $request, PricingService $pricing): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1'],
        ]);

        $booking = DB::transaction(function () use ($data, $request, $pricing) {
            // Verrou pessimiste : évite deux réservations simultanées de la même chambre
            $room = Room::whereKey($data['room_id'])->active()->lockForUpdate()->first();

            if (!$room) {
                abort(404);
            }
            if ($data['guests'] > $room->capacity) {
                return back()->withErrors([
                    'guests' => __('booking.capacity_exceeded', ['max' => $room->capacity]),
                ])->withInput();
            }
            if (!$room->isAvailableBetween($data['check_in'], $data['check_out'])) {
                return back()->withErrors([
                    'check_in' => __('booking.unavailable'),
                ])->withInput();
            }

            $quote = $pricing->quote($room->base_price, $data['check_in'], $data['check_out']);

            return $request->user()->bookings()->create([
                'room_id' => $room->id,
                'check_in' => $data['check_in'],
                'check_out' => $data['check_out'],
                'guests' => $data['guests'],
                'total_price' => $quote['totalPrice'],
                'status' => 'confirmed',
            ]);
        });

        // Si la transaction a renvoyé une redirection d'erreur, la retourner telle quelle
        if ($booking instanceof RedirectResponse) {
            return $booking;
        }

        return redirect()
            ->route('bookings.index')
            ->with('success', __('booking.success', ['total' => number_format($booking->total_price, 0, ',', ' ')]));
    }

    /** Annuler SA réservation : POST /reservations/{booking}/annuler */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        // 404 pour la réservation d'autrui : ne révèle pas son existence
        abort_unless($booking->user_id === $request->user()->id, 404);

        if (!$booking->isCancellable()) {
            return back()->withErrors(['booking' => __('booking.cannot_cancel')]);
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', __('booking.cancelled'));
    }
}
