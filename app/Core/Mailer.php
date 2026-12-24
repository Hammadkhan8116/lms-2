<?php
/**
 * Minimal mailer.
 * MAIL_DRIVER=log writes messages to storage/logs/mail.log (default, works
 * everywhere with zero configuration). Set MAIL_DRIVER=smtp in .env to send
 * through a real SMTP server.
 */
final class Mailer
{
    public static function send(string $to, string $subject, string $body): bool
    {
        if (MAIL_DRIVER === 'log') {
            $dir = STORAGE_PATH . '/logs';
            if (!is_dir($dir)) {
                mkdir($dir, 0750, true);
            }
            $line = sprintf(
                "[%s] TO: %s | SUBJECT: %s\n%s\n%s\n",
                date('Y-m-d H:i:s'), $to, $subject, $body, str_repeat('-', 60)
            );
            return file_put_contents($dir . '/mail.log', $line, FILE_APPEND) !== false;
        }

        // SMTP path via PHP mail() fallback (configure sendmail on the host).
        $headers = "From: " . MAIL_FROM . "\r\n" .
                   "Reply-To: " . MAIL_FROM . "\r\n" .
                   "Content-Type: text/plain; charset=UTF-8\r\n" .
                   "X-Mailer: PHP/" . PHP_VERSION;
        return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
    }
}
