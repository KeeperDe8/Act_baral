<?php
require_once __DIR__ . '/../partials/header.php';
require_roles(['staff','admin']);
require_once __DIR__ . '/../lib/shop.php';

$pdo = db();
$message = '';

if (is_post() && isset($_POST['approve_order'])) {
    $orderId = (int)$_POST['order_id'];
    approve_order($orderId, $_SESSION['user']['id']);
    $message = 'Order approved.';
}

if (is_post() && isset($_POST['ship_order'])) {
    $orderId = (int)$_POST['order_id'];
    ship_order($orderId, $_SESSION['user']['id']);

    $stmt = $pdo->prepare("SELECT o.id, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = :id");
    $stmt->execute(['id' => $orderId]);
    $order = $stmt->fetch();
    if ($order) {
        send_email($order['email'], 'Order Shipped', 'Your order #' . $order['id'] . ' has been shipped.');
    }
    $message = 'Order marked as shipped. Customer email sent.';
}

$orders = get_orders();
?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
	<div>
		<h2 class="mb-0">Orders</h2>
		<div class="text-muted">Approve and ship customer orders</div>
	</div>
</div>

<?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>

<div class="card">
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-striped align-middle mb-0">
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
            <td>
					<?php if ($o['status'] === 'pending'): ?>
						<span class="badge text-bg-warning">pending</span>
					<?php elseif ($o['status'] === 'approved'): ?>
						<span class="badge text-bg-info">approved</span>
					<?php else: ?>
						<span class="badge text-bg-success">shipped</span>
					<?php endif; ?>
				</td>
            <td>₱<?= h($o['total']) ?></td>
            <td>
                <?php if ($o['status'] === 'pending'): ?>
                    <form method="post">
                        <input type="hidden" name="order_id" value="<?= h($o['id']) ?>">
                        <button class="btn btn-sm btn-outline-primary" type="submit" name="approve_order">Approve</button>
                    </form>
                <?php elseif ($o['status'] === 'approved'): ?>
					<form method="post">
						<input type="hidden" name="order_id" value="<?= h($o['id']) ?>">
						<button class="btn btn-sm btn-primary" type="submit" name="ship_order">Ship + Email</button>
					</form>
                <?php else: ?>
					<em class="text-muted">Shipped</em>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
			</table>
		</div>
	</div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
