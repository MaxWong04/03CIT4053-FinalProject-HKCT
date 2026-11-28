<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG
   Date: 2026-11-27
   Assignment Title: Final Project Part II - HKCS Dynamic Website (PHP + XML)
   File Description: Session helpers - start a hardened session, expose the
                     signed-in member, and guard pages that need a login.
   ========================================================================= */

require_once __DIR__ . '/config.php';

/**
 * Start the PHP session once, with cookie flags that block script access.
 *
 * Output: void
 */
function auth_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,   // JavaScript cannot read the session cookie
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Return the member stored in the session, or null when nobody is signed in.
 *
 * Output: array|null - ['id' => int, 'name' => string, 'email' => string]
 */
function auth_user(): ?array
{
    auth_start();
    if (empty($_SESSION['user'])) {
        return null;
    }
    return $_SESSION['user'];
}

/**
 * Put a verified member into the session. The id is regenerated to defeat
 * session fixation attacks.
 *
 * Input : $user - ['id', 'name', 'email']
 * Output: void
 */
function auth_login(array $user): void
{
    auth_start();
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'    => (int)$user['id'],
        'name'  => (string)$user['name'],
        'email' => (string)$user['email'],
    ];
}

/**
 * Destroy the session completely.
 */
function auth_logout(): void
{
    auth_start();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

/**
 * Redirect guests to the login page, remembering where they wanted to go.
 */
function auth_require(): void
{
    if (auth_user() === null) {
        $_SESSION['after_login'] = $_SERVER['REQUEST_URI'] ?? 'index.php';
        header('Location: login.php?need=1');
        exit;
    }
}

/**
 * One-time flash message helpers (used after redirects).
 */
function flash_set(string $key, string $message): void
{
    auth_start();
    $_SESSION['flash'][$key] = $message;
}

function flash_take(string $key): string
{
    auth_start();
    $message = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);
    return $message;
}
