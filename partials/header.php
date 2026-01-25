<?php
require_once __DIR__ . '/../lib/bootstrap.php';
$user = current_user();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PC Parts Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= h(url('assets/styles.css')) ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-dark-subtle">
    <div class="container">
        <a class="navbar-brand" href="<?= h(url('index.php')) ?>">PC Parts Shop</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= h(url('index.php')) ?>">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= h(url('cart.php')) ?>">Cart</a></li>
                <?php if ($user && $user['role'] === 'regular'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= h(url('orders.php')) ?>">My Orders</a></li>
                <?php endif; ?>
                <?php if ($user && $user['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= h(url('admin/dashboard.php')) ?>">Dashboard</a></li>
                <?php endif; ?>
                <?php if ($user && $user['role'] === 'staff'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= h(url('staff/dashboard.php')) ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= h(url('staff/products.php')) ?>">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= h(url('staff/purchases.php')) ?>">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= h(url('staff/customers.php')) ?>">Customers</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if ($user): ?>
                    <li class="nav-item"><span class="navbar-text me-3">Hi, <?= h($user['username']) ?> (<?= h($user['role']) ?>)</span></li>
                    <li class="nav-item"><a class="nav-link" href="<?= h(url('logout.php')) ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= h(url('login.php')) ?>">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= h(url('register.php')) ?>">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
