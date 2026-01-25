<?php
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/lib/shop.php';

require_login();
$user = current_user();

$orderId = checkout_cart($user['id']);
if ($orderId === 0) {
    $message = 'Your cart is empty.';
} elseif ($orderId === -1) {
    $message = 'Not enough stock for one or more items in your cart.';
} else {
    $message = 'Order placed. Waiting for staff approval.';
}
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Checkout</h2>
                <div class="alert <?= ($orderId === 0 || $orderId === -1) ? 'alert-warning' : 'alert-success' ?> mb-3"><?= h($message) ?></div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary" href="<?= h(url('index.php')) ?>">Back to shop</a>
                    <?php if ($orderId > 0): ?>
                        <a class="btn btn-outline-primary" href="<?= h(url('orders.php')) ?>">View my orders</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
