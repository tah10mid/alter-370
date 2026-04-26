<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

/**
 * Build a configured PHPMailer instance using values from .env.
 *
 * Throws if PHPMailer isn't installed (run `composer install`).
 */
function mailer(): PHPMailer
{
    $autoload = dirname(__DIR__, 2) . '/vendor/autoload.php';
    if (!file_exists($autoload)) {
        throw new RuntimeException(
            'PHPMailer not installed. Run: composer install'
        );
    }
    require_once $autoload;

    $m = new PHPMailer(true);
    $m->isSMTP();
    $m->Host       = (string) env('MAIL_HOST', 'smtp.gmail.com');
    $m->SMTPAuth   = true;
    $m->Username   = (string) env('MAIL_USER', '');
    $m->Password   = (string) env('MAIL_PASS', '');
    $m->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $m->Port       = (int) (env('MAIL_PORT', '587') ?? 587);
    $m->CharSet    = 'UTF-8';

    $fromAddr = (string) (env('MAIL_FROM_ADDR') ?: env('MAIL_USER'));
    $fromName = (string) env('MAIL_FROM_NAME', 'ThesisFinder');
    if ($fromAddr !== '') {
        $m->setFrom($fromAddr, $fromName);
    }
    return $m;
}

/**
 * Convenience: send a transactional email. Returns true on success.
 * Caller decides what to do on false (e.g. log).
 */
function send_mail(string $toEmail, string $toName, string $subject, string $htmlBody, ?string $textBody = null): bool
{
    try {
        $m = mailer();
        $m->addAddress($toEmail, $toName);
        $m->isHTML(true);
        $m->Subject = $subject;
        $m->Body    = $htmlBody;
        $m->AltBody = $textBody ?? strip_tags($htmlBody);
        return $m->send();
    } catch (Throwable $e) {
        error_log('[mail] ' . $e->getMessage());
        return false;
    }
}
