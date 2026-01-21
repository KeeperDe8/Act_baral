<?php
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/lib/shop.php';

require_login();
$user = current_user();

$orderId = checkout_cart($user['id']);
if ($orderId === 0) {
    $message = 'Your cart is empty.';
} else {
    $message = 'Order placed. Waiting for approval.';
}
?>

<h2>Checkout</h2>
<div class="notice"><?= h($message) ?></div>
<a href="<?= h(url('index.php')) ?>">Back to shop</a>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
