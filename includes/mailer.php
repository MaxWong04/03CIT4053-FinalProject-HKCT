<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG
   Date: 2026-11-27
   Assignment Title: Final Project Part II - HKCS Dynamic Website (PHP + XML)
   File Description: Minimal SMTP client used to deliver the 6-digit
                     forgot-password code to a Gmail inbox.
                     No third-party library (e.g. PHPMailer) is used, because
                     the brief forbids external PHP libraries: everything here
                     is built on PHP's own stream functions.
   ========================================================================= */

require_once __DIR__ . '/config.php';

/**
 * Send one plain-text email through Gmail SMTP over SSL.
 *
 * Input : $to - recipient address; $subject - subject line; $body - plain text
 * Output: bool - true when the server accepted the message
 */
function smtp_send(string $to, string $subject, string $body): bool
{
    // Development switch: write the message to storage/logs/mail.log instead
    // of contacting Gmail. Turn MAIL_DRY_RUN off in config.php for the demo.
    if (MAIL_DRY_RUN) {
        return mail_log($to, $subject, $body);
    }

    $socket = @stream_socket_client(
        SMTP_HOST . ':' . SMTP_PORT,
        $errno,
        $errstr,
        20,
        STREAM_CLIENT_CONNECT
    );
    if ($socket === false) {
        error_log('SMTP connect failed: ' . $errstr);
        return false;
    }
    stream_set_timeout($socket, 20);

    // Read a (possibly multi-line) SMTP reply: "250-first" ... "250 last"
    $read = function () use ($socket): string {
        $reply = '';
        while (($line = fgets($socket, 515)) !== false) {
            $reply .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return $reply;
    };
    $cmd = function (string $command) use ($socket, $read): string {
        fwrite($socket, $command . "\r\n");
        return $read();
    };

    $read();                                        // 220 greeting
    $cmd('EHLO ' . (gethostname() ?: 'localhost'));
    $cmd('AUTH LOGIN');
    $cmd(base64_encode(SMTP_USER));
    $cmd(base64_encode(SMTP_PASS));
    $reply = $cmd('MAIL FROM:<' . SMTP_USER . '>');
    if (strpos($reply, '250') !== 0) {
        fclose($socket);
        return false;
    }
    $cmd('RCPT TO:<' . $to . '>');
    $cmd('DATA');

    // Headers are ASCII only; the subject is encoded per RFC 2047.
    $payload  = 'From: ' . encode_header(SMTP_FROM_NAME) . ' <' . SMTP_USER . ">\r\n";
    $payload .= 'To: <' . $to . ">\r\n";
    $payload .= 'Subject: ' . encode_header($subject) . "\r\n";
    $payload .= "MIME-Version: 1.0\r\n";
    $payload .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $payload .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $payload .= chunk_split(base64_encode($body), 76, "\r\n");
    $payload .= "\r\n.\r\n";

    $sent = true;
    fwrite($socket, $payload);
    $reply = $read();
    if (strpos($reply, '250') !== 0) {
        $sent = false;
    }
    $cmd('QUIT');
    fclose($socket);
    return $sent;
}

/**
 * RFC 2047 encode a header value so Chinese text survives the SMTP headers.
 */
function encode_header(string $value): string
{
    if (preg_match('/[\x80-\xFF]/', $value)) {
        return '=?UTF-8?B?' . base64_encode($value) . '?=';
    }
    return $value;
}

/**
 * Development fallback: append the message to storage/logs/mail.log so the
 * verification code can still be read while SMTP is not configured.
 */
function mail_log(string $to, string $subject, string $body): bool
{
    $dir = HKCS_ROOT . '/storage/logs';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $entry = sprintf(
        "[%s] to=%s subject=%s\n%s\n%s\n",
        date('Y-m-d H:i:s'),
        $to,
        $subject,
        $body,
        str_repeat('-', 60)
    );
    return file_put_contents($dir . '/mail.log', $entry, FILE_APPEND | LOCK_EX) !== false;
}

/**
 * Compose and send the password-reset verification email.
 *
 * Input : $to - member's Gmail; $code - 6-digit code; $name - member name
 * Output: bool
 */
function send_verification_code(string $to, string $code, string $name = ''): bool
{
    $subject = 'Your HKCS password reset code';
    $body  = "Hello" . ($name !== '' ? ' ' . $name : '') . ",\n\n";
    $body .= "Your HKCS Member Portal verification code is:\n\n";
    $body .= "    {$code}\n\n";
    $body .= 'The code expires in ' . CODE_TTL_MINUTES . " minutes and can be used once.\n";
    $body .= "If you did not request a password reset, you can ignore this message.\n\n";
    $body .= SITE_NAME . " Secretariat\n";
    return smtp_send($to, $subject, $body);
}
