<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG
   Date: 2026-11-27
   Assignment Title: Final Project Part II - HKCS Dynamic Website (PHP + XML)
   File Description: Ends the member session and returns to the login page.
   ========================================================================= */

require_once __DIR__ . '/includes/auth.php';

auth_logout();
header('Location: login.php?logged_out=1');
exit;
