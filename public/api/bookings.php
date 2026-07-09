<?php
/**
 * api/bookings.php — Réservations du client connecté (session requise).
 *
 *   POST /api/bookings.php                    { roomId, checkIn, checkOut, guests }
 *   GET  /api/bookings.php?action=mine        historique de SES réservations
 *   POST /api/bookings.php?action=cancel&id=5 annuler SA réservation
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/pricing.php';

$user = require_auth();
$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

/* ---------- Historique ---------- */
if ($method === 'GET' && $action === 'mine') {
    $stmt = db()->prepare(
        'SELECT b.id, b.check_in, b.check_out, b.guests, b.total_price, b.status, b.created_at,
                r.id AS room_id, r.name AS room_name, r.type AS room_type, r.image_url
           FROM bookings b
           JOIN rooms r ON r.id = b.room_id
          WHERE b.user_id = ?
          ORDER BY b.check_in DESC'
    );
    $stmt->execute([$user['id']]);
    $bookings = $stmt->fetchAll();
    json_response(['count' => count($bookings), 'bookings' => $bookings]);
}

/* ---------- Annulation ---------- */
if ($method === 'POST' && $action === 'cancel') {
    $id = (int) ($_GET['id'] ?? 0);
    $stmt = db()->prepare('SELECT id, user_id, check_in, status FROM bookings WHERE id = ?');
    $stmt->execute([$id]);
    $booking = $stmt->fetch();

    // 404 aussi pour la réservation d'autrui : ne révèle pas son existence
    if (!$booking || (int) $booking['user_id'] !== $user['id']) {
        json_error('NOT_FOUND', 'Réservation introuvable.', 404);
    }
    if ($booking['status'] === 'cancelled') {
        json_error('ALREADY_CANCELLED', 'Réservation déjà annulée.', 400);
    }
    if ($booking['check_in'] <= date('Y-m-d')) {
        json_error('TOO_LATE', 'Impossible d\'annuler un séjour commencé ou passé.', 400);
    }

    db()->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?")->execute([$id]);
    json_response(['id' => $id, 'status' => 'cancelled']);
}

/* ---------- Création ---------- */
if ($method === 'POST' && $action === '') {
    $body = request_body();
    $roomId = (int) ($body['roomId'] ?? 0);
    $checkIn = $body['checkIn'] ?? null;
    $checkOut = $body['checkOut'] ?? null;
    $guests = max(1, (int) ($body['guests'] ?? 1));

    if ($error = validate_dates($checkIn, $checkOut)) {
        json_error('INVALID_DATES', $error, 400);
    }
    if ($checkIn < date('Y-m-d')) {
        json_error('PAST_DATE', 'La date d\'arrivée est déjà passée.', 400);
    }

    $pdo = db();
    try {
        // Transaction + verrou : évite deux réservations simultanées de la même chambre
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'SELECT id, capacity, base_price FROM rooms WHERE id = ? AND is_active = TRUE FOR UPDATE'
        );
        $stmt->execute([$roomId]);
        $room = $stmt->fetch();
        if (!$room) {
            $pdo->rollBack();
            json_error('NOT_FOUND', 'Chambre introuvable.', 404);
        }
        if ($guests > (int) $room['capacity']) {
            $pdo->rollBack();
            json_error('CAPACITY_EXCEEDED', "Cette chambre accueille au maximum {$room['capacity']} personne(s).", 400);
        }

        // Vérification de disponibilité (chevauchement de dates)
        $stmt = $pdo->prepare(
            "SELECT id FROM bookings
              WHERE room_id = ? AND status = 'confirmed'
                AND check_in < ? AND check_out > ?
              LIMIT 1"
        );
        $stmt->execute([$roomId, $checkOut, $checkIn]);
        if ($stmt->fetch()) {
            $pdo->rollBack();
            json_error('ROOM_UNAVAILABLE', 'La chambre n\'est plus disponible sur ces dates.', 409);
        }

        // Prix TOUJOURS recalculé côté serveur (jamais confié au client)
        $quote = compute_stay_price((float) $room['base_price'], $checkIn, $checkOut);

        $stmt = $pdo->prepare(
            'INSERT INTO bookings (user_id, room_id, check_in, check_out, guests, total_price)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$user['id'], $roomId, $checkIn, $checkOut, $guests, $quote['totalPrice']]);
        $bookingId = (int) $pdo->lastInsertId();

        $pdo->commit();

        json_response([
            'id' => $bookingId,
            'roomId' => $roomId,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $guests,
            'status' => 'confirmed',
        ] + $quote, 201);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

json_error('NOT_FOUND', 'Action inconnue.', 404);
