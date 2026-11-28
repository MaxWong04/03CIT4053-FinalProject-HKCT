<?php
require_once __DIR__ . '/includes/storage.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hkcs_csrf_is_valid()) {
    http_response_code(400);
    exit('Invalid sign-out request.');
}

$_SESSION = [];
$cookieParameters = session_get_cookie_params();
if (ini_get('session.use_cookies')) {
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $cookieParameters['path'],
        'domain' => $cookieParameters['domain'],
        'secure' => $cookieParameters['secure'],
        'httponly' => $cookieParameters['httponly'],
        'samesite' => $cookieParameters['samesite'] ?? 'Lax',
    ]);
}
session_destroy();

header('Location: login.php');
exit;
