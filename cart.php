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
<?php if ($message): ?><div class="notice"><?= h($message) ?></div><?php endif; ?>

<?php if (!$items): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
<table>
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
                    <input type="number" name="quantity" min="1" value="<?= h($item['quantity']) ?>" style="width:90px;">
                    <button type="submit" name="update_item">Update</button>
                </form>
            </td>
            <td>₱<?= h($item['price'] * $item['quantity']) ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="item_id" value="<?= h($item['id']) ?>">
                    <button type="submit" name="delete_item" class="secondary">Remove</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Grand Total: ₱<?= h($grand) ?></h3>
<form method="post" action="<?= h(url('checkout.php')) ?>">
    <input type="submit" value="Checkout">
</form>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
