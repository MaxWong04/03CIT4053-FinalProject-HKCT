<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG
   Date: 2026-11-16
   Assignment Title: Final Project Part II - HKCS Dynamic Website (PHP + XML)
   File Description: Shared PHP Header reproducing the exact HKCS top bar, SVG logo, and 9-item navigation bar
   ========================================================================= */

if (file_exists(__DIR__ . '/data.php')) {
    require_once __DIR__ . '/data.php';
}

// Session helpers are needed by the header to show the signed-in member.
require_once __DIR__ . '/auth.php';

// Start the session before any HTML is printed, otherwise PHP cannot send
// the session cookie and every page would raise a warning.
auth_start();

if (!isset($pageTitle)) {
    $pageTitle = "Hong Kong Computer Society | 香港電腦學會";
}

// Fallback contact info in case data.php is not loaded separately
if (!isset($contactInfo)) {
    $contactInfo = [
        'address' => 'Room 1003, 10/F, Harbour Crystal Centre, 100 Granville Road, Tsim Sha Tsui East, Kowloon, Hong Kong',
        'email'   => 'hkcs@hkcs.org.hk',
        'phone'   => '(852) 2834-2228'
    ];
}

// Official 9-item HKCS navigation bar mapped to all required project PHP pages
$officialNavItems = [
    ['text' => 'HOME',               'url' => 'index.php'],
    ['text' => 'OVERVIEW',           'url' => 'faq.php'],
    ['text' => 'PUBLICATIONS',       'url' => 'event-detail.php?id=4'],
    ['text' => 'EVENTS',             'url' => 'events.php'],
    ['text' => 'MEMBERSHIP',         'url' => 'register.php'],
    ['text' => 'SPECIALIST GROUPS',  'url' => 'event-detail.php?id=2'],
    ['text' => 'INDUSTRY GROUPS',    'url' => 'events.php'],
    ['text' => 'DIGITAL LEADERSHIP', 'url' => 'login.php'],
    ['text' => 'IT JOB OPENINGS',    'url' => 'contact.php']
];

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Viewport meta tag ensuring responsive layout across desktop, tablet (768px), and mobile (576px) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>

    <!-- Official Bootstrap 5.3.3 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom global stylesheet using relative path -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-white">

    <!-- Start of Top Information Bar: Reproduces exact two-line contact strip & social icons -->
    <div class="top-bar py-2 bg-white border-bottom" style="font-size: 0.82rem; color: #555555;">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <!-- Left Contact Rows -->
            <div>
                <div class="d-flex flex-wrap align-items-center gap-3 mb-1">
                    <a href="#main-content" class="text-decoration-none text-secondary">Skip to main content</a>
                    <span class="d-inline-flex align-items-center gap-1">
                        <!-- Inline SVG Location Pin -->
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="#0088cc" aria-hidden="true">
                            <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                        </svg>
                        <?php echo htmlspecialchars($contactInfo['address'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-4">
                    <span class="d-inline-flex align-items-center gap-1">
                        <!-- Inline SVG Phone Icon -->
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="#0088cc" aria-hidden="true">
                            <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
                        </svg>
                        <?php echo htmlspecialchars($contactInfo['phone'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <a href="mailto:<?php echo htmlspecialchars($contactInfo['email'], ENT_QUOTES, 'UTF-8'); ?>" class="text-decoration-none text-secondary d-inline-flex align-items-center gap-1">
                        <!-- Inline SVG Envelope Icon -->
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="#0088cc" aria-hidden="true">
                            <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                        </svg>
                        <?php echo htmlspecialchars($contactInfo['email'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </div>
            </div>

            <!-- Right Social Media Icons (Pure Inline SVGs - Zero external libraries) -->
            <div class="d-flex align-items-center gap-3 text-muted">
                <a href="contact.php" class="text-muted" title="Facebook" aria-label="Facebook">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/></svg>
                </a>
                <a href="contact.php" class="text-muted" title="LinkedIn" aria-label="LinkedIn">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor"><path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z"/></svg>
                </a>
                <a href="contact.php" class="text-muted" title="Twitter" aria-label="Twitter">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor"><path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z"/></svg>
                </a>
                <a href="contact.php" class="text-muted" title="YouTube" aria-label="YouTube">
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="currentColor"><path d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.007 2.007 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.007 2.007 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31.4 31.4 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.007 2.007 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A99.788 99.788 0 0 1 7.858 2h.193zM6.4 5.209v4.818l4.157-2.408L6.4 5.209z"/></svg>
                </a>
            </div>
        </div>
    </div>
    <!-- End of Top Information Bar -->

    <!-- Start of Main Header: Crisp HKCS Vector SVG Logo + Member Login, Join Now & Search Icon -->
    <header class="py-3 bg-white">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <!-- Official HKCS Vector SVG Logo -->
            <a href="index.php" class="d-flex align-items-center text-decoration-none" title="Hong Kong Computer Society 香港電腦學會">
                <svg class="brand-logo-svg" height="68" viewBox="0 0 460 110" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Hong Kong Computer Society Logo">
                    <g transform="translate(0, 5)">
                        <rect x="0" y="0" width="32" height="100" rx="2" fill="#002b66" />
                        <path d="M 10 0 L 22 0 L 22 40 L 32 40 L 32 60 L 22 60 L 22 100 L 10 100 Z" fill="#ffffff" />
                        <rect x="36" y="0" width="100" height="100" rx="2" fill="#009640" />
                        <path d="M 116 24 C 94 12, 62 24, 62 50 C 62 76, 94 88, 116 76 L 116 60 C 100 68, 80 62, 80 50 C 80 38, 100 32, 116 40 Z" fill="#ffffff" />
                        <path d="M 104 38 C 94 34, 88 42, 94 48 C 100 54, 108 52, 108 60 C 108 68, 90 68, 86 62 L 93 54 C 97 58, 102 58, 102 54 C 102 50, 94 51, 94 43 C 94 35, 108 33, 110 42 Z" fill="#009640" />
                    </g>
                    <g fill="#002b66">
                        <text x="155" y="32" font-family="'Segoe UI', Arial, Helvetica, sans-serif" font-weight="900" font-size="27" letter-spacing="1">HONG KONG</text>
                        <text x="155" y="62" font-family="'Segoe UI', Arial, Helvetica, sans-serif" font-weight="900" font-size="27" letter-spacing="0.5">COMPUTER SOCIETY</text>
                        <text x="155" y="96" font-family="'Microsoft JhengHei', 'PingFang TC', sans-serif" font-weight="900" font-size="30" letter-spacing="3.5">香港電腦學會</text>
                    </g>
                </svg>
            </a>

            <!-- Right Action Buttons: signed-in state, Member Login, Join Now & Search -->
            <div class="d-flex align-items-center gap-2">
                <?php if (auth_user() !== null): ?>
                    <?php $signedIn = auth_user(); ?>
                    <span class="small text-secondary d-none d-lg-inline">
                        Signed in as <strong><?php echo htmlspecialchars($signedIn['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    </span>
                    <a href="logout.php" class="btn text-white fw-bold px-3 py-2 rounded-1" style="background-color: #10069f; font-size: 0.85rem;">Log Out</a>
                <?php else: ?>
                    <a href="login.php" class="btn text-white fw-bold px-3 py-2 rounded-1" style="background-color: #10069f; font-size: 0.85rem;">Member Login</a>
                    <a href="register.php" class="btn text-white fw-bold px-3 py-2 rounded-1" style="background-color: #10069f; font-size: 0.85rem;">Join Now</a>
                <?php endif; ?>
                <a href="events.php" class="btn btn-link text-secondary p-2" title="Search Events &amp; Programmes" aria-label="Search">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                </a>
            </div>
        </div>
    </header>
    <!-- End of Main Header -->

    <!-- Start of Primary Navigation Bar: Exact 9 official HKCS menu items -->
    <nav class="navbar navbar-expand-lg navbar-dark hkcs-navbar sticky-top" style="background-color: #10069f;">
        <div class="container">
            <!-- Mobile hamburger toggle button -->
            <button class="navbar-toggler my-1" type="button" data-bs-toggle="collapse" data-bs-target="#hkcsNavbar" aria-controls="hkcsNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Collapsible 9-item navigation menu -->
            <div class="collapse navbar-collapse" id="hkcsNavbar">
                <ul class="navbar-nav w-100 justify-content-center gap-lg-2">
                    <?php foreach ($officialNavItems as $item): ?>
                        <?php $itemFile = strtok($item['url'], '?'); ?>
                        <li class="nav-item">
                            <a class="nav-link px-2 py-3 text-uppercase fw-bold <?php echo ($currentPage === $itemFile) ? 'active' : ''; ?>" 
                               style="font-size: 0.78rem; letter-spacing: 0.4px;"
                               href="<?php echo htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>
    <!-- End of Primary Navigation Bar -->

    <!-- Start of Main Content Wrapper -->
    <main id="main-content">