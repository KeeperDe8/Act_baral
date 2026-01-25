<?php
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/lib/shop.php';

$user = current_user();
if (!$user) {
    redirect('login.php');
}

$items = get_cart_items($user['id']);
$message = '';

if (is_post() && isset($_POST['update_item'])) {
    $itemId = (int)$_POST['item_id'];
    $qty = max(1, (int)$_POST['quantity']);
    update_cart_item($itemId, $qty);
    $items = get_cart_items($user['id']);
    $message = 'Cart updated.';
}

if (is_post() && isset($_POST['delete_item'])) {
    $itemId = (int)$_POST['item_id'];
    delete_cart_item($itemId);
    $items = get_cart_items($user['id']);
    $message = 'Item removed.';
}
?>

<h2>Your Cart</h2>
<?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>

<?php if (!$items): ?>
	<div class="alert alert-info">Your cart is empty.</div>
<?php else: ?>
	<div class="card">
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-striped align-middle mb-0">
    <thead>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php $grand = 0; foreach ($items as $item): $grand += $item['price'] * $item['quantity']; ?>
        <tr>
            <td><?= h($item['name']) ?></td>
            <td>₱<?= h($item['price']) ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="item_id" value="<?= h($item['id']) ?>">
					<div class="d-flex gap-2">
						<input class="form-control form-control-sm" type="number" name="quantity" min="1" value="<?= h($item['quantity']) ?>" style="width: 90px;">
						<button class="btn btn-sm btn-outline-primary" type="submit" name="update_item">Update</button>
					</div>
                </form>
            </td>
            <td>₱<?= h($item['price'] * $item['quantity']) ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="item_id" value="<?= h($item['id']) ?>">
					<button class="btn btn-sm btn-outline-danger" type="submit" name="delete_item">Remove</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
				</table>
			</div>

			<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
				<div class="h5 mb-0">Grand Total: ₱<?= h($grand) ?></div>
				<form method="post" action="<?= h(url('checkout.php')) ?>">
					<button class="btn btn-primary" type="submit">Checkout</button>
				</form>
			</div>
		</div>
	</div>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
