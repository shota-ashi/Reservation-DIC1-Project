<?php
/**
 * api/config.php
 * Socle commun de l'API : connexion PDO, session, helpers JSON et auth.
 * Inclus au début de chaque endpoint.
 */

declare(strict_types=1);
ini_set('default_charset', 'utf-8');

// ---------- Configuration BDD (XAMPP par défaut) ----------
const DB_HOST = 'localhost';
const DB_PORT = 3306;
const DB_NAME = 'hotel_reservation';
const DB_USER = 'root';
const DB_PASSWORD = '';

// ---------- Session (authentification côté serveur) ----------
session_set_cookie_params([
    'httponly' => true,      // inaccessible en JavaScript (anti-XSS)
    'samesite' => 'Lax',     // limite les requêtes cross-site (anti-CSRF)
]);
session_start();

header('Content-Type: application/json; charset=utf-8');

/**
 * Connexion PDO partagée (lazy).
 * ERRMODE_EXCEPTION + requêtes préparées natives => anti-injection SQL.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

/** Envoie une réponse JSON et termine le script. */
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Raccourci pour les erreurs : { error, message }. */
function json_error(string $code, string $message, int $status): never
{
    json_response(['error' => $code, 'message' => $message], $status);
}

/** Décode le corps JSON de la requête (ou tableau vide). */
function request_body(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '[]', true);
    return is_array($data) ? $data : [];
}

/** Utilisateur connecté (depuis la session) ou null. */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Exige un utilisateur connecté, sinon 401. */
function require_auth(): array
{
    $user = current_user();
    if ($user === null) {
        json_error('AUTH_REQUIRED', 'Authentification requise.', 401);
    }
    return $user;
}

/** Exige le rôle admin, sinon 403. */
function require_admin(): array
{
    $user = require_auth();
    if ($user['role'] !== 'admin') {
        json_error('FORBIDDEN', 'Accès réservé aux administrateurs.', 403);
    }
    return $user;
}

/** Valide un couple de dates 'YYYY-MM-DD'. Retourne un message d'erreur ou null. */
function validate_dates(?string $checkIn, ?string $checkOut): ?string
{
    $re = '/^\d{4}-\d{2}-\d{2}$/';
    if (!preg_match($re, $checkIn ?? '') || !preg_match($re, $checkOut ?? '')) {
        return 'Dates invalides (format attendu : YYYY-MM-DD).';
    }
    if ($checkOut <= $checkIn) {
        return "La date de départ doit être postérieure à la date d'arrivée.";
    }
    return null;
}

/**
 * Gestionnaire d'exceptions global : ne divulgue jamais les détails internes.
 */
set_exception_handler(function (Throwable $e): void {
    error_log('[ERREUR API] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'SERVER_ERROR', 'message' => 'Une erreur interne est survenue.']);
});
