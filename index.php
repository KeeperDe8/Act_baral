<?php
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/lib/shop.php';

$user = current_user();
$products = get_products();
$message = '';
$error = '';

if (is_post() && isset($_POST['add_to_cart'])) {
    if (!$user || $user['role'] === 'guest') {
        $error = 'Guest users cannot add to cart. Please register and verify your email.';
    } elseif ($user['role'] !== 'regular' && $user['role'] !== 'admin' && $user['role'] !== 'staff') {
        $error = 'Only verified users can add to cart.';
    } else {
        $productId = (int)$_POST['product_id'];
        $qty = max(1, (int)$_POST['quantity']);
        add_to_cart($user['id'], $productId, $qty);
        $message = 'Added to cart.';
    }
}
?>

<?php if ($message): ?><div class="notice"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>

<h2>Products</h2>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($products as $p): ?>
        <tr>
            <td><?= h($p['name']) ?></td>
            <td>₱<?= h($p['price']) ?></td>
            <td><?= h($p['stock']) ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= h($p['id']) ?>">
                    <input type="number" name="quantity" min="1" value="1" style="width:90px;">
                    <button type="submit" name="add_to_cart" <?= (!$user || $user['role'] === 'guest') ? 'disabled' : '' ?>>Add to Cart</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
