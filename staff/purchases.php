<?php
require_once __DIR__ . '/../partials/header.php';
require_roles(['staff','admin']);
require_once __DIR__ . '/../lib/shop.php';

$pdo = db();
$message = '';

if (is_post() && isset($_POST['approve_order'])) {
    $orderId = (int)$_POST['order_id'];
    approve_order($orderId, $_SESSION['user']['id']);

    $stmt = $pdo->prepare("SELECT o.id, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = :id");
    $stmt->execute(['id' => $orderId]);
    $order = $stmt->fetch();
    if ($order) {
        send_email($order['email'], 'Order Shipped', 'Your order #' . $order['id'] . ' has been shipped.');
    }
    $message = 'Order approved and shipment email sent.';
}

$orders = get_orders();
?>

<h2>Approve Purchases</h2>
<?php if ($message): ?><div class="notice"><?= h($message) ?></div><?php endif; ?>
<div class="card">
<table>
    <thead>
        <tr>
            <th>Order #</th>
            <th>Email</th>
            <th>Status</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
        <tr>
            <td><?= h($o['id']) ?></td>
            <td><?= h($o['email']) ?></td>
            <td><span class="badge <?= h($o['status']) ?>"><?= h($o['status']) ?></span></td>
            <td>₱<?= h($o['total']) ?></td>
            <td>
                <?php if ($o['status'] === 'pending'): ?>
                    <form method="post">
                        <input type="hidden" name="order_id" value="<?= h($o['id']) ?>">
                        <button type="submit" name="approve_order">Approve</button>
                    </form>
                <?php else: ?>
                    <em>Approved</em>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
