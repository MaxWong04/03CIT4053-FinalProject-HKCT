<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG
   Date: 2026-11-27
   Assignment Title: Final Project Part II - HKCS Dynamic Website (PHP + XML)
   File Description: Global configuration - site constants, XML paths, verification policy,
                     and SMTP credentials used by the forgot-password flow.
   ========================================================================= */

// --- Site ---
define('SITE_NAME', 'Hong Kong Computer Society');
define('SITE_URL', 'http://localhost/htdocs(1)');   // change to your XAMPP folder name if different

// --- Data layer (all records live in XML files; no MySQL is used) ---
define('HKCS_ROOT', dirname(__DIR__));
define('DATA_DIR', HKCS_ROOT . '/data');

// --- Verification code policy (used by forget-password.php) ---
define('CODE_TTL_MINUTES', 10);   // a code stays valid for 10 minutes
define('CODE_MAX_TRIES', 5);      // wrong attempts before the code is burned
define('CODE_LENGTH', 6);         // 6-digit numeric code

// --- Email (Gmail SMTP) ---
// Put your own Gmail address and a 16-character App Password below.
// Gmail requires 2-Step Verification before an App Password can be generated.
define('SMTP_HOST', 'ssl://smtp.gmail.com');
define('SMTP_PORT', 465);
define('SMTP_USER', 'your.address@gmail.com');      // <-- replace
define('SMTP_PASS', 'your-app-password');           // <-- replace (App Password, not the login password)
define('SMTP_FROM_NAME', 'HKCS Membership');

// When SMTP is not configured yet, keep this true so the code is written to
// storage/logs/mail.log instead of being sent - handy while developing offline.
define('MAIL_DRY_RUN', true);
