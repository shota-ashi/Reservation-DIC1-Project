<?php
/**
 * api/admin.php — Tableau de bord admin (session + rôle admin requis).
 *
 *   GET    /api/admin.php?resource=bookings            toutes les réservations
 *   POST   /api/admin.php?resource=rooms               ajouter une chambre
 *   PUT    /api/admin.php?resource=rooms&id=3          modifier une chambre
 *   DELETE /api/admin.php?resource=rooms&id=3          désactiver (soft delete)
 *   GET    /api/admin.php?resource=seasons             lister les saisons
 *   POST   /api/admin.php?resource=seasons             créer une saison
 *   DELETE /api/admin.php?resource=seasons&id=2        supprimer une saison
 */

require_once __DIR__ . '/config.php';

require_admin();

const ROOM_TYPES = ['simple', 'double', 'suite'];

$resource = $_GET['resource'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

/** Valide le corps d'une chambre. Retourne un message d'erreur ou null. */
function validate_room_body(array $body): ?string
{
    foreach (['roomNumber', 'name', 'type', 'capacity', 'basePrice'] as $field) {
        if (!isset($body[$field]) || $body[$field] === '') {
            return 'Champs requis : roomNumber, name, type, capacity, basePrice.';
        }
    }
    if (!in_array($body['type'], ROOM_TYPES, true)) {
        return 'Type de chambre invalide (simple, double, suite).';
    }
    if ((int) $body['capacity'] < 1) {
        return 'Capacité invalide.';
    }
    if ((float) $body['basePrice'] <= 0) {
        return 'Prix de base invalide.';
    }
    return null;
}

switch ("$method $resource") {

    /* ---------------- RÉSERVATIONS ---------------- */
    case 'GET bookings':
        $bookings = db()->query(
            'SELECT b.id, b.check_in, b.check_out, b.guests, b.total_price, b.status, b.created_at,
                    CONCAT(u.first_name, " ", u.last_name) AS client_name, u.email AS client_email,
                    r.name AS room_name, r.room_number
               FROM bookings b
               JOIN users u ON u.id = b.user_id
               JOIN rooms r ON r.id = b.room_id
              ORDER BY b.created_at DESC'
        )->fetchAll();
        json_response(['count' => count($bookings), 'bookings' => $bookings]);

    /* ---------------- CHAMBRES ---------------- */
    case 'POST rooms':
        $body = request_body();
        if ($error = validate_room_body($body)) {
            json_error('VALIDATION', $error, 400);
        }
        try {
            $stmt = db()->prepare(
                'INSERT INTO rooms (room_number, name, type, capacity, base_price, description, amenities, image_url)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $body['roomNumber'], $body['name'], $body['type'],
                (int) $body['capacity'], (float) $body['basePrice'],
                $body['description'] ?? null,
                $body['amenities'] ?? null,
                $body['imageUrl'] ?? null,
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                json_error('DUPLICATE', 'Ce numéro de chambre existe déjà.', 409);
            }
            throw $e;
        }
        json_response(['id' => (int) db()->lastInsertId()], 201);

    case 'PUT rooms':
        $body = request_body();
        if ($error = validate_room_body($body)) {
            json_error('VALIDATION', $error, 400);
        }
        $stmt = db()->prepare(
            'UPDATE rooms
                SET room_number = ?, name = ?, type = ?, capacity = ?, base_price = ?,
                    description = ?, amenities = ?, image_url = ?
              WHERE id = ?'
        );
        $stmt->execute([
            $body['roomNumber'], $body['name'], $body['type'],
            (int) $body['capacity'], (float) $body['basePrice'],
            $body['description'] ?? null,
            $body['amenities'] ?? null,
            $body['imageUrl'] ?? null,
            $id,
        ]);
        if ($stmt->rowCount() === 0) {
            json_error('NOT_FOUND', 'Chambre introuvable.', 404);
        }
        json_response(['id' => $id, 'updated' => true]);

    case 'DELETE rooms':
        // Suppression douce : préserve l'historique des réservations
        $stmt = db()->prepare('UPDATE rooms SET is_active = FALSE WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            json_error('NOT_FOUND', 'Chambre introuvable.', 404);
        }
        json_response(['id' => $id, 'deleted' => true]);

    /* ---------------- SAISONS TARIFAIRES ---------------- */
    case 'GET seasons':
        $seasons = db()->query(
            'SELECT id, name, start_date, end_date, multiplier FROM seasons_pricing ORDER BY start_date'
        )->fetchAll();
        json_response(['seasons' => $seasons]);

    case 'POST seasons':
        $body = request_body();
        $name = $body['name'] ?? '';
        $startDate = $body['startDate'] ?? '';
        $endDate = $body['endDate'] ?? '';
        $multiplier = (float) ($body['multiplier'] ?? 0);
        if ($name === '' || $startDate === '' || $endDate === '' || $multiplier <= 0) {
            json_error('VALIDATION', 'Champs requis : name, startDate, endDate, multiplier.', 400);
        }
        if ($endDate < $startDate) {
            json_error('VALIDATION', 'Dates invalides.', 400);
        }
        $stmt = db()->prepare(
            'INSERT INTO seasons_pricing (name, start_date, end_date, multiplier) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, $startDate, $endDate, $multiplier]);
        json_response(['id' => (int) db()->lastInsertId()], 201);

    case 'DELETE seasons':
        $stmt = db()->prepare('DELETE FROM seasons_pricing WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            json_error('NOT_FOUND', 'Saison introuvable.', 404);
        }
        json_response(['id' => $id, 'deleted' => true]);

    default:
        json_error('NOT_FOUND', 'Ressource inconnue.', 404);
}
