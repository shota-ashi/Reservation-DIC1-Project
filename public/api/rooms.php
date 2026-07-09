<?php
/**
 * api/rooms.php — Consultation publique des chambres.
 *
 *   GET /api/rooms.php                                  liste + filtres
 *       ?type=simple|double|suite &capacity=2 &maxPrice=50000
 *       &checkIn=YYYY-MM-DD &checkOut=YYYY-MM-DD        (disponibilité)
 *   GET /api/rooms.php?id=3                             détail + galerie photos
 *   GET /api/rooms.php?id=3&action=quote&checkIn=..&checkOut=..   devis saisonnier
 *   GET /api/rooms.php?id=3&action=availability&checkIn=..&checkOut=..
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/pricing.php';

const ROOM_TYPES = ['simple', 'double', 'suite'];

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_error('METHOD_NOT_ALLOWED', 'Méthode non autorisée.', 405);
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$action = $_GET['action'] ?? '';

/* ================= DÉTAIL / DEVIS / DISPONIBILITÉ ================= */
if ($id !== null) {
    $stmt = db()->prepare(
        'SELECT id, room_number, name, type, capacity, base_price, description, amenities, image_url
           FROM rooms WHERE id = ? AND is_active = TRUE'
    );
    $stmt->execute([$id]);
    $room = $stmt->fetch();
    if (!$room) {
        json_error('NOT_FOUND', 'Chambre introuvable.', 404);
    }
    $room['base_price'] = (float) $room['base_price'];
    $room['amenities'] = $room['amenities'] ? explode(',', $room['amenities']) : [];

    // Devis dynamique (prorata saisonnier), affiché AVANT confirmation
    if ($action === 'quote' || $action === 'availability') {
        $checkIn = $_GET['checkIn'] ?? null;
        $checkOut = $_GET['checkOut'] ?? null;
        if ($error = validate_dates($checkIn, $checkOut)) {
            json_error('INVALID_DATES', $error, 400);
        }

        // Chambre déjà réservée sur ces dates ? (chevauchement)
        $stmt = db()->prepare(
            "SELECT id FROM bookings
              WHERE room_id = ? AND status = 'confirmed'
                AND check_in < ? AND check_out > ?
              LIMIT 1"
        );
        $stmt->execute([$id, $checkOut, $checkIn]);
        $available = $stmt->fetch() === false;

        $quote = compute_stay_price($room['base_price'], $checkIn, $checkOut);
        json_response([
            'roomId' => (int) $room['id'],
            'roomName' => $room['name'],
            'basePrice' => $room['base_price'],
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'available' => $available,
        ] + $quote);
    }

    // Galerie photos pour le carousel
    $stmt = db()->prepare('SELECT url FROM room_images WHERE room_id = ? ORDER BY position');
    $stmt->execute([$id]);
    $room['images'] = array_column($stmt->fetchAll(), 'url');
    if (!$room['images'] && $room['image_url']) {
        $room['images'] = [$room['image_url']]; // repli : image principale seule
    }

    json_response($room);
}

/* ================= LISTE + FILTRES ================= */
// Construction dynamique MAIS 100% paramétrée (aucune valeur concaténée)
$conditions = ['r.is_active = TRUE'];
$params = [];

$type = $_GET['type'] ?? '';
if ($type !== '') {
    if (!in_array($type, ROOM_TYPES, true)) {
        json_error('INVALID_TYPE', 'Type de chambre inconnu.', 400);
    }
    $conditions[] = 'r.type = ?';
    $params[] = $type;
}

$capacity = $_GET['capacity'] ?? '';
if ($capacity !== '') {
    if (!ctype_digit($capacity) || (int) $capacity < 1) {
        json_error('INVALID_CAPACITY', 'Capacité invalide.', 400);
    }
    $conditions[] = 'r.capacity >= ?';
    $params[] = (int) $capacity;
}

$maxPrice = $_GET['maxPrice'] ?? '';
if ($maxPrice !== '') {
    if (!is_numeric($maxPrice) || (float) $maxPrice < 0) {
        json_error('INVALID_PRICE', 'Prix maximum invalide.', 400);
    }
    $conditions[] = 'r.base_price <= ?';
    $params[] = (float) $maxPrice;
}

// Filtre de disponibilité : exclut les chambres ayant une réservation
// confirmée qui chevauche [checkIn, checkOut)
$checkIn = $_GET['checkIn'] ?? '';
$checkOut = $_GET['checkOut'] ?? '';
if ($checkIn !== '' || $checkOut !== '') {
    if ($error = validate_dates($checkIn, $checkOut)) {
        json_error('INVALID_DATES', $error, 400);
    }
    $conditions[] = "r.id NOT IN (
        SELECT b.room_id FROM bookings b
         WHERE b.status = 'confirmed'
           AND b.check_in < ? AND b.check_out > ?
    )";
    $params[] = $checkOut;
    $params[] = $checkIn;
}

$stmt = db()->prepare(
    'SELECT r.id, r.room_number, r.name, r.type, r.capacity,
            r.base_price, r.description, r.amenities, r.image_url
       FROM rooms r
      WHERE ' . implode(' AND ', $conditions) . '
      ORDER BY r.base_price ASC'
);
$stmt->execute($params);
$rooms = array_map(function (array $r): array {
    $r['base_price'] = (float) $r['base_price'];
    $r['amenities'] = $r['amenities'] ? explode(',', $r['amenities']) : [];
    return $r;
}, $stmt->fetchAll());

json_response(['count' => count($rooms), 'rooms' => $rooms]);
