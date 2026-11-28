<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG
   Date: 2026-11-27
   Assignment Title: Final Project Part II - HKCS Dynamic Website (PHP + XML)
   File Description: Page 4 of 8 - Forgot Password / Account Recovery (forget-password.php)
                     Three-step flow: request code -> verify code -> set new password.
                     The verification email is really sent through Gmail SMTP, and
                     every issued code is stored in data/codes.xml (expiry + retries).
   ========================================================================= */

$pageTitle = "Forget Password | Hong Kong Computer Society (HKCS)";

require_once __DIR__ . '/includes/xml_helper.php';
require_once __DIR__ . '/includes/validate.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/mailer.php';

auth_start();

$step    = 'request';          // request | verify | reset | done
$message = '';
$status  = '';

// Resume the flow when the page is refreshed mid-way through
if (!empty($_SESSION['reset_email'])) {
    $step = !empty($_SESSION['reset_verified']) ? 'reset' : 'verify';
}
if (!empty($_SESSION['reset_done'])) {
    $step = 'done';
    unset($_SESSION['reset_done']);
}

/**
 * Replace (or create) the verification record for one email address.
 * Only one active code per address is kept, so requesting again invalidates
 * the previous code.
 */
function save_code(SimpleXMLElement $codes, string $email, string $code): void
{
    // SimpleXML iterates with the element name as key, so remove by index.
    for ($i = count($codes->code) - 1; $i >= 0; $i--) {
        if (strcasecmp((string)$codes->code[$i]->email, $email) === 0) {
            unset($codes->code[$i]);
        }
    }
    $node = $codes->addChild('code');
    $node->addChild('email', x_clean($email));
    $node->addChild('code', $code);                       // 6-digit numeric code
    $node->addChild('expires_at', (string)(time() + CODE_TTL_MINUTES * 60));
    $node->addChild('tries', '0');
}

/** Remove the code rows that belong to one email address. */
function delete_codes(SimpleXMLElement $codes, string $email): void
{
    for ($i = count($codes->code) - 1; $i >= 0; $i--) {
        if (strcasecmp((string)$codes->code[$i]->email, $email) === 0) {
            unset($codes->code[$i]);
        }
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';

    /* ---------------- Step 1: request a code ---------------- */
    if ($action === 'request') {
        $email = strtolower(trim($_POST['recovery_email'] ?? ''));

        $error = validate_email($email, true);
        if ($error !== '') {
            $status  = 'danger';
            $message = $error;
            $step    = 'request';
        } else {
            // The address must belong to an existing member
            $users  = xml_load('users.xml', 'users');
            $member = null;
            foreach ($users->user as $candidate) {
                if (strcasecmp((string)$candidate->email, $email) === 0) {
                    $member = $candidate;
                    break;
                }
            }

            if ($member === null) {
                // Do not reveal whether the address exists: same wording either way
                $status  = 'success';
                $message = 'If that Gmail address is registered, a verification code has been sent to it.';
                $step    = 'request';
            } else {
                $code  = str_pad((string)random_int(0, 999999), CODE_LENGTH, '0', STR_PAD_LEFT);
                $codes = xml_load('codes.xml', 'codes');
                save_code($codes, $email, $code);
                xml_save($codes, 'codes.xml');

                if (send_verification_code($email, $code, (string)$member->username)) {
                    $_SESSION['reset_email']    = $email;
                    $_SESSION['reset_verified'] = false;
                    $status  = 'success';
                    $message = 'A 6-digit verification code has been sent to <strong>' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</strong>. It expires in ' . CODE_TTL_MINUTES . ' minutes.';
                    $step    = 'verify';
                } else {
                    $status  = 'danger';
                    $message = 'The verification email could not be sent. Please try again later.';
                    $step    = 'request';
                }
            }
        }

    /* ---------------- Step 2: verify the code ---------------- */
    } elseif ($action === 'verify') {
        $email = $_SESSION['reset_email'] ?? '';
        $typed = preg_replace('/\D/', '', $_POST['code'] ?? '');
        $codes = xml_load('codes.xml', 'codes');
        $record = null;

        foreach ($codes->code as $node) {
            if (strcasecmp((string)$node->email, $email) === 0) {
                $record = $node;
                break;
            }
        }

        if ($email === '' || $record === null) {
            $status  = 'danger';
            $message = 'Your session has expired. Please request a new code.';
            $step    = 'request';
            unset($_SESSION['reset_email'], $_SESSION['reset_verified']);
        } elseif ((int)$record->tries >= CODE_MAX_TRIES) {
            $status  = 'danger';
            $message = 'Too many incorrect attempts. Please request a new code.';
            delete_codes($codes, $email);
            xml_save($codes, 'codes.xml');
            unset($_SESSION['reset_email'], $_SESSION['reset_verified']);
            $step = 'request';
        } elseif ((int)$record->expires_at < time()) {
            $status  = 'danger';
            $message = 'That code has expired. Please request a new one.';
            delete_codes($codes, $email);
            xml_save($codes, 'codes.xml');
            unset($_SESSION['reset_email'], $_SESSION['reset_verified']);
            $step = 'request';
        } elseif (!hash_equals((string)$record->code, $typed)) {
            $record->tries = (string)((int)$record->tries + 1);
            xml_save($codes, 'codes.xml');
            $left    = CODE_MAX_TRIES - (int)$record->tries;
            $status  = 'danger';
            $message = 'The code is incorrect. ' . max(0, $left) . ' attempt(s) left.';
            $step    = 'verify';
        } else {
            $_SESSION['reset_verified'] = true;
            $status  = 'success';
            $message = 'Code verified. Please choose a new password.';
            $step    = 'reset';
        }

    /* ---------------- Step 3: set the new password ---------------- */
    } elseif ($action === 'reset') {
        $email = $_SESSION['reset_email'] ?? '';
        $new   = $_POST['new_password'] ?? '';
        $again = $_POST['confirm_password'] ?? '';

        if ($email === '' || empty($_SESSION['reset_verified'])) {
            $status  = 'danger';
            $message = 'Please verify your code first.';
            $step    = 'request';
        } else {
            $error = validate_password($new);
            if ($error === '' && $new !== $again) {
                $error = 'The two passwords do not match.';
            }

            if ($error !== '') {
                $status  = 'danger';
                $message = $error;
                $step    = 'reset';
            } else {
                $users   = xml_load('users.xml', 'users');
                $updated = false;
                foreach ($users->user as $user) {
                    if (strcasecmp((string)$user->email, $email) === 0) {
                        $user->password_hash = password_hash($new, PASSWORD_DEFAULT);
                        $updated = true;
                        break;
                    }
                }

                if ($updated && xml_save($users, 'users.xml')) {
                    $codes = xml_load('codes.xml', 'codes');
                    delete_codes($codes, $email);
                    xml_save($codes, 'codes.xml');
                    unset($_SESSION['reset_email'], $_SESSION['reset_verified']);
                    $_SESSION['reset_done'] = true;
                    $status  = 'success';
                    $message = 'Your password has been updated. You can now sign in with the new password.';
                    $step    = 'done';
                } else {
                    $status  = 'danger';
                    $message = 'The password could not be updated. Please try again.';
                    $step    = 'reset';
                }
            }
        }
    }
}

$maskedEmail = '';
if (!empty($_SESSION['reset_email'])) {
    $parts = explode('@', $_SESSION['reset_email']);
    $name  = $parts[0] ?? '';
    $maskedEmail = substr($name, 0, 2) . str_repeat('*', max(1, strlen($name) - 2)) . '@' . ($parts[1] ?? '');
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Start of Page Banner: Sub-page title header for Password Recovery -->
<section class="page-banner text-center">
    <div class="container">
        <h1 class="fw-bold mb-2">Password Recovery</h1>
        <p class="mb-0 text-white-50">Reset your HKCS Member Portal credentials securely</p>
    </div>
</section>
<!-- End of Page Banner -->

<!-- Start of Forget Password Form Section: step-based recovery card -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="auth-card p-4 p-lg-5 bg-white">
                    <h4 class="fw-bold mb-2" style="color: var(--hkcs-primary);">
                        <?php if ($step === 'request'): ?>Forgot Your Password?
                        <?php elseif ($step === 'verify'): ?>Enter Verification Code
                        <?php elseif ($step === 'reset'): ?>Choose a New Password
                        <?php else: ?>Password Updated<?php endif; ?>
                    </h4>

                    <p class="text-muted small mb-4">
                        <?php if ($step === 'request'): ?>
                            Enter the Gmail address registered with your HKCS membership. We will email you a 6-digit verification code.
                        <?php elseif ($step === 'verify'): ?>
                            Code sent to <strong><?php echo htmlspecialchars($maskedEmail, ENT_QUOTES, 'UTF-8'); ?></strong>. It expires in <?php echo CODE_TTL_MINUTES; ?> minutes and allows <?php echo CODE_MAX_TRIES; ?> attempts.
                        <?php elseif ($step === 'reset'): ?>
                            Your identity has been verified. Choose a password of at least 8 characters with uppercase, lowercase and a digit.
                        <?php else: ?>
                            Your password has been changed successfully.
                        <?php endif; ?>
                    </p>

                    <?php if ($message !== ''): ?>
                        <div class="alert alert-<?php echo $status === 'danger' ? 'danger' : 'success'; ?> small" role="alert">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($step === 'request'): ?>
                        <form method="POST" action="forget-password.php" novalidate>
                            <input type="hidden" name="action" value="request">
                            <div class="mb-3">
                                <label for="recoveryEmail" class="form-label fw-bold small">Registered Email Address</label>
                                <input type="email" class="form-control" id="recoveryEmail" name="recovery_email"
                                       placeholder="e.g., member@gmail.com" required autocomplete="email">
                                <div class="form-text">A Gmail address is required because the code is delivered there.</div>
                            </div>
                            <button type="submit" class="btn btn-hkcs-primary w-100 py-2 mb-3">Send Verification Code</button>
                        </form>

                    <?php elseif ($step === 'verify'): ?>
                        <form method="POST" action="forget-password.php" novalidate>
                            <input type="hidden" name="action" value="verify">
                            <div class="mb-3">
                                <label for="resetCode" class="form-label fw-bold small">6-digit Code</label>
                                <input type="text" class="form-control text-center fs-4" id="resetCode" name="code"
                                       inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required
                                       placeholder="000000" autocomplete="one-time-code">
                            </div>
                            <button type="submit" class="btn btn-hkcs-primary w-100 py-2 mb-3">Verify Code</button>
                        </form>
                        <form method="POST" action="forget-password.php" class="text-center mb-3">
                            <input type="hidden" name="action" value="request">
                            <input type="hidden" name="recovery_email" value="<?php echo htmlspecialchars($_SESSION['reset_email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" class="btn btn-link btn-sm p-0">Resend code</button>
                        </form>

                    <?php elseif ($step === 'reset'): ?>
                        <form method="POST" action="forget-password.php" novalidate>
                            <input type="hidden" name="action" value="reset">
                            <div class="mb-3">
                                <label for="newPassword" class="form-label fw-bold small">New Password</label>
                                <input type="password" class="form-control" id="newPassword" name="new_password"
                                       minlength="8" required autocomplete="new-password">
                            </div>
                            <div class="mb-4">
                                <label for="confirmPassword" class="form-label fw-bold small">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirmPassword" name="confirm_password"
                                       minlength="8" required autocomplete="new-password">
                            </div>
                            <button type="submit" class="btn btn-hkcs-primary w-100 py-2 mb-3">Update Password</button>
                        </form>

                    <?php else: ?>
                        <a href="login.php" class="btn btn-hkcs-primary w-100 py-2 mb-3">Go to Member Login</a>
                    <?php endif; ?>

                    <!-- Return Links to Login and Register Pages -->
                    <div class="d-flex justify-content-between small pt-3 border-top">
                        <a href="login.php" class="fw-bold text-decoration-none" style="color: var(--hkcs-primary);">&larr; Back to Member Login</a>
                        <a href="register.php" class="text-muted text-decoration-none">Create New Account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End of Forget Password Form Section -->

<?php
require_once __DIR__ . '/includes/footer.php';
?>
