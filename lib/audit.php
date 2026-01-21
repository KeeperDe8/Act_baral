<?php
require_once __DIR__ . '/../db/database.php';

function audit_log(?int $userId, string $action, string $details): void {
    $pdo = db();
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, details, created_at, ip_address)
        VALUES (:u, :a, :d, :c, :ip)");
    $stmt->execute([
        'u' => $userId,
        'a' => $action,
        'd' => $details,
        'c' => date('Y-m-d H:i:s'),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    ]);
}
