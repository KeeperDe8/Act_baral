<?php

function h(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    $target = url($path);
    header('Location: ' . $target);
    exit;
}

function is_post(): bool {
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function require_login(): void {
    if (!isset($_SESSION['user'])) {
        redirect('login.php');
    }
}

function require_role(string $role): void {
    require_login();
    if (($_SESSION['user']['role'] ?? '') !== $role) {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}

function require_roles(array $roles): void {
    require_login();
    $role = $_SESSION['user']['role'] ?? '';
    if (!in_array($role, $roles, true)) {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}

function url(string $path): string {
    $path = ltrim($path, '/');
    $base = defined('BASE_URL') ? BASE_URL : '';
    if ($base === '') {
        return '/' . $path;
    }
    return $base . '/' . $path;
}
