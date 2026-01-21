<?php
// db/database.php

const DB_HOST = 'localhost';
const DB_NAME = 'mike_db';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

function ensure_default_users(): void {
    $pdo = db();
    $stmt = $pdo->query("SELECT COUNT(*) AS cnt FROM users");
    $row = $stmt->fetch();
    if ((int)$row['cnt'] > 0) {
        return;
    }

    $now = date('Y-m-d H:i:s');
    $adminHash = password_hash('Admin123!', PASSWORD_DEFAULT);
    $staffHash = password_hash('Staff123!', PASSWORD_DEFAULT);
    $guestHash = password_hash('Guest123!', PASSWORD_DEFAULT);

    $insert = $pdo->prepare("INSERT INTO users (username, email, first_name, last_name, password_hash, role, status, failed_attempts, lock_until, created_at)
        VALUES (:u, :e, :f, :l, :p, :r, 'active', 0, NULL, :c)");

    $insert->execute([
        'u' => 'admin_sec',
        'e' => 'admin_sec@example.com',
        'f' => 'Admin',
        'l' => 'Security',
        'p' => $adminHash,
        'r' => 'admin',
        'c' => $now,
    ]);
    $insert->execute([
        'u' => 'staff_user',
        'e' => 'staff_user@example.com',
        'f' => 'Staff',
        'l' => 'User',
        'p' => $staffHash,
        'r' => 'staff',
        'c' => $now,
    ]);
    $insert->execute([
        'u' => 'guest_user',
        'e' => 'guest_user@example.com',
        'f' => 'Guest',
        'l' => 'User',
        'p' => $guestHash,
        'r' => 'guest',
        'c' => $now,
    ]);
}
