<?php
require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/audit.php';

function phpmailer_available(): bool {
    return file_exists(__DIR__ . '/phpmailer/src/PHPMailer.php');
}

function get_mail_config(): array {
    return [
        'driver' => defined('MAIL_DRIVER') ? MAIL_DRIVER : (getenv('MAIL_DRIVER') ?: 'mail'),
        'host' => defined('MAIL_HOST') ? MAIL_HOST : (getenv('MAIL_HOST') ?: ''),
        'port' => defined('MAIL_PORT') ? (int)MAIL_PORT : (int)(getenv('MAIL_PORT') ?: 587),
        'username' => defined('MAIL_USERNAME') ? MAIL_USERNAME : (getenv('MAIL_USERNAME') ?: ''),
        'password' => defined('MAIL_PASSWORD') ? MAIL_PASSWORD : (getenv('MAIL_PASSWORD') ?: ''),
        'encryption' => defined('MAIL_ENCRYPTION') ? MAIL_ENCRYPTION : (getenv('MAIL_ENCRYPTION') ?: 'tls'),
        'from_email' => defined('MAIL_FROM_EMAIL') ? MAIL_FROM_EMAIL : (getenv('MAIL_FROM_EMAIL') ?: 'no-reply@localhost'),
        'from_name' => defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : (getenv('MAIL_FROM_NAME') ?: 'PC Parts Shop'),
    ];
}

function send_email(string $to, string $subject, string $body): void {
    $pdo = db();
    $stmt = $pdo->prepare("INSERT INTO email_outbox (recipient, subject, body, created_at)
        VALUES (:r, :s, :b, :c)");
    $stmt->execute([
        'r' => $to,
        's' => $subject,
        'b' => $body,
        'c' => date('Y-m-d H:i:s'),
    ]);

    $config = get_mail_config();
    $sent = false;

    if ($config['driver'] === 'smtp' && phpmailer_available()) {
        require_once __DIR__ . '/phpmailer/src/Exception.php';
        require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
        require_once __DIR__ . '/phpmailer/src/SMTP.php';

        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->Port = $config['port'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['username'];
            $mail->Password = $config['password'];
            if ($config['encryption'] === 'ssl') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($config['encryption'] === 'tls') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            }

            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addAddress($to);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->AltBody = strip_tags($body);
            $mail->isHTML(true);
            $mail->send();
            $sent = true;
        } catch (Throwable $e) {
            $sent = false;
        }
    }

    if (!$sent) {
        @mail($to, $subject, $body);
    }

    audit_log(null, 'email_queued', 'Email queued to ' . $to . ' with subject ' . $subject);
}
