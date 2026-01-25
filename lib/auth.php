<?php
require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/audit.php';

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function login_user(string $usernameOrEmail, string $password): array {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u OR email = :u LIMIT 1");
    $stmt->execute(['u' => $usernameOrEmail]);
    $user = $stmt->fetch();

    if (!$user) {
        return ['ok' => false, 'message' => 'Invalid credentials.'];
    }

    if ($user['status'] !== 'active') {
        return ['ok' => false, 'message' => 'Account is not active.'];
    }

    if (!empty($user['lock_until'])) {
        $lockUntil = strtotime($user['lock_until']);
        if ($lockUntil > time()) {
            $remaining = ceil(($lockUntil - time()) / 60);
            return ['ok' => false, 'message' => 'Account locked. Try again in ' . $remaining . ' minute(s).'];
        }
    }

    if (!password_verify($password, $user['password_hash'])) {
        $failed = (int)$user['failed_attempts'] + 1;
        $lockUntil = null;
        if ($failed >= 3) {
            $lockUntil = date('Y-m-d H:i:s', time() + 15 * 60);
        }
        $upd = $pdo->prepare("UPDATE users SET failed_attempts = :f, lock_until = :l WHERE id = :id");
        $upd->execute([
            'f' => $failed,
            'l' => $lockUntil,
            'id' => $user['id'],
        ]);
        audit_log($user['id'], 'login_failed', 'Failed login attempt');
        return ['ok' => false, 'message' => 'Invalid credentials.'];
    }

    $upd = $pdo->prepare("UPDATE users SET failed_attempts = 0, lock_until = NULL WHERE id = :id");
    $upd->execute(['id' => $user['id']]);

    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];

    audit_log($user['id'], 'login_success', 'User logged in');
    return ['ok' => true, 'message' => 'Logged in.'];
}

function logout_user(): void {
    if (isset($_SESSION['user'])) {
        audit_log($_SESSION['user']['id'], 'logout', 'User logged out');
    }
    $_SESSION = [];
    session_destroy();
}

function register_regular_user(string $email, string $username, string $firstName, string $lastName, string $password): array {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :e LIMIT 1");
    $stmt->execute(['e' => $email]);
    if ($stmt->fetch()) {
        return ['ok' => false, 'message' => 'Email already registered.'];
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u LIMIT 1");
    $stmt->execute(['u' => $username]);
    if ($stmt->fetch()) {
        return ['ok' => false, 'message' => 'Username already taken.'];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $now = date('Y-m-d H:i:s');

    $ins = $pdo->prepare("INSERT INTO users (username, email, first_name, last_name, password_hash, role, status, failed_attempts, lock_until, created_at)
        VALUES (:u, :e, :f, :l, :p, 'regular', 'pending', 0, NULL, :c)");
    $ins->execute([
        'u' => $username,
        'e' => $email,
        'f' => $firstName,
        'l' => $lastName,
        'p' => $hash,
        'c' => $now,
    ]);

    // Capture the new user id immediately; audit_log() also writes to DB and would overwrite lastInsertId().
    $userId = (int)$pdo->lastInsertId();

    audit_log(null, 'register_request', 'Registration requested for ' . $email);
    return ['ok' => true, 'user_id' => $userId];
}

function set_user_password(int $userId, string $password): void {
    $pdo = db();
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $upd = $pdo->prepare("UPDATE users SET password_hash = :p WHERE id = :id");
    $upd->execute(['p' => $hash, 'id' => $userId]);
}
