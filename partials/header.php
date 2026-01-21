<?php
require_once __DIR__ . '/../lib/bootstrap.php';
$user = current_user();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure Shop</title>
    <link rel="stylesheet" href="<?= h(url('assets/styles.css')) ?>">
</head>
<body>
<header>
    <div>
        <a href="<?= h(url('index.php')) ?>">Secure Shop</a>
        <a href="<?= h(url('cart.php')) ?>">Cart</a>
    </div>
    <div class="nav-right">
        <?php if ($user): ?>
            <span>Hi, <?= h($user['username']) ?> (<?= h($user['role']) ?>)</span>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="<?= h(url('admin/users.php')) ?>">Users</a>
                <a href="<?= h(url('admin/purchases.php')) ?>">Purchases</a>
                <a href="<?= h(url('admin/audit.php')) ?>">Audit Logs</a>
            <?php endif; ?>
            <?php if ($user['role'] === 'staff'): ?>
                <a href="<?= h(url('staff/products.php')) ?>">Products</a>
                <a href="<?= h(url('staff/purchases.php')) ?>">Approvals</a>
            <?php endif; ?>
            <a href="<?= h(url('logout.php')) ?>">Logout</a>
        <?php else: ?>
            <a href="<?= h(url('login.php')) ?>">Login</a>
            <a href="<?= h(url('register.php')) ?>">Register</a>
        <?php endif; ?>
    </div>
</header>
<div class="container">
