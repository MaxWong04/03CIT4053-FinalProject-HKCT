<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG
   Date: 2026-11-27
   Assignment Title: Final Project Part II - HKCS Dynamic Website (PHP + XML)
   File Description: Server-side form validation rules for registration,
                     login and password reset. These rules mirror the HTML5
                     attributes on the forms (required / minlength / pattern),
                     because the browser check alone can always be bypassed.
   ========================================================================= */

require_once __DIR__ . '/config.php';

/**
 * Validate a password against the rules stated in our presentation slides:
 * at least 8 characters, and at least one uppercase letter, one lowercase
 * letter and one digit.
 *
 * Input : $password - raw password
 * Output: string - empty string when valid, otherwise the error message
 */
function validate_password(string $password): string
{
    if ($password === '') {
        return 'Password is required.';
    }
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return 'Password must contain at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        return 'Password must contain at least one lowercase letter.';
    }
    if (!preg_match('/\d/', $password)) {
        return 'Password must contain at least one digit.';
    }
    if (preg_match('/\s/', $password)) {
        return 'Password must not contain spaces.';
    }
    return '';
}

/**
 * Validate an email address. The project brief requires a real Gmail address
 * because the forgot-password code is delivered there.
 *
 * Input : $email - raw email; $gmailOnly - require the @gmail.com domain
 * Output: string - empty string when valid, otherwise the error message
 */
function validate_email(string $email, bool $gmailOnly = true): string
{
    if ($email === '') {
        return 'Email address is required.';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return 'Please enter a valid email address.';
    }
    if ($gmailOnly && !preg_match('/@gmail\.com$/i', $email)) {
        return 'Please use a Gmail address (@gmail.com) so we can send the verification email.';
    }
    return '';
}

/**
 * Validate a display name: 2-20 visible characters after trimming.
 *
 * Input : $name - raw name
 * Output: string - empty string when valid, otherwise the error message
 */
function validate_name(string $name): string
{
    if ($name === '') {
        return 'Name is required.';
    }
    $length = mb_strlen($name, 'UTF-8');
    if ($length < 2 || $length > 20) {
        return 'Name must be between 2 and 20 characters.';
    }
    return '';
}

/**
 * Keep only the first error of a list so the page shows one clear message,
 * or an empty string when everything passed.
 *
 * Input : $messages - array of error strings
 * Output: string
 */
function first_error(array $messages): string
{
    foreach ($messages as $message) {
        if ($message !== '') {
            return $message;
        }
    }
    return '';
}
