<?php
require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/audit.php';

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

    @mail($to, $subject, $body);
    audit_log(null, 'email_queued', 'Email queued to ' . $to . ' with subject ' . $subject);
}
