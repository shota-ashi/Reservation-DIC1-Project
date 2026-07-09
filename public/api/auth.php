<?php
/**
 * api/auth.php — Authentification par session PHP.
 *
 *   POST /api/auth.php?action=register  { lastName, firstName, email, password }
 *   POST /api/auth.php?action=login     { email, password }
 *   POST /api/auth.php?action=logout
 *   GET  /api/auth.php?action=me        -> utilisateur connecté ou null
 */

require_once __DIR__ . '/config.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

/** Enregistre l'utilisateur en session et renvoie sa fiche publique. */
function open_session(array $user): array
{
    // Regénère l'ID de session à la connexion (anti-fixation de session)
    session_regenerate_id(true);
    $publicUser = [
        'id' => (int) $user['id'],
        'lastName' => $user['last_name'],
        'firstName' => $user['first_name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
    $_SESSION['user'] = $publicUser;
    return $publicUser;
}

switch ("$method $action") {

    /* ---------- Inscription (toujours rôle client) ---------- */
    case 'POST register':
        $body = request_body();
        $lastName = trim($body['lastName'] ?? '');
        $firstName = trim($body['firstName'] ?? '');
        $email = strtolower(trim($body['email'] ?? ''));
        $password = $body['password'] ?? '';

        if ($lastName === '' || $firstName === '' || $email === '' || $password === '') {
            json_error('MISSING_FIELDS', 'Tous les champs sont obligatoires.', 400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_error('INVALID_EMAIL', 'Adresse email invalide.', 400);
        }
        if (strlen($password) < 8) {
            json_error('WEAK_PASSWORD', 'Le mot de passe doit contenir au moins 8 caractères.', 400);
        }

        // Email déjà utilisé ? (requête préparée)
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            json_error('EMAIL_TAKEN', 'Un compte existe déjà avec cet email.', 409);
        }

        $stmt = db()->prepare(
            'INSERT INTO users (last_name, first_name, email, password_hash) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$lastName, $firstName, $email, password_hash($password, PASSWORD_BCRYPT)]);

        $user = open_session([
            'id' => db()->lastInsertId(),
            'last_name' => $lastName,
            'first_name' => $firstName,
            'email' => $email,
            'role' => 'client',
        ]);
        json_response(['user' => $user], 201);

    /* ---------- Connexion ---------- */
    case 'POST login':
        $body = request_body();
        $email = strtolower(trim($body['email'] ?? ''));
        $password = $body['password'] ?? '';

        if ($email === '' || $password === '') {
            json_error('MISSING_FIELDS', 'Email et mot de passe requis.', 400);
        }

        $stmt = db()->prepare(
            'SELECT id, last_name, first_name, email, password_hash, role FROM users WHERE email = ?'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Message volontairement identique pour email inconnu / mauvais mot de passe
        if (!$user || !password_verify($password, $user['password_hash'])) {
            json_error('BAD_CREDENTIALS', 'Email ou mot de passe incorrect.', 401);
        }

        json_response(['user' => open_session($user)]);

    /* ---------- Déconnexion ---------- */
    case 'POST logout':
        $_SESSION = [];
        session_destroy();
        json_response(['loggedOut' => true]);

    /* ---------- Session courante ---------- */
    case 'GET me':
        json_response(['user' => current_user()]);

    default:
        json_error('NOT_FOUND', 'Action inconnue.', 404);
}
