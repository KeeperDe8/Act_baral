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

<?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Shop Computer Parts</h2>
        <div class="text-muted">CPU, GPU, RAM, storage, and more</div>
    </div>
    <?php if (!$user): ?>
        <a class="btn btn-outline-primary" href="<?= h(url('login.php')) ?>">Login to Buy</a>
    <?php elseif ($user['role'] === 'guest'): ?>
        <a class="btn btn-outline-primary" href="<?= h(url('register.php')) ?>">Verify Email to Buy</a>
    <?php endif; ?>
</div>

<div class="row g-3">
    <?php foreach ($products as $p): ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card product-card h-100">
                <img src="<?= h(product_image_url($p)) ?>" class="card-img-top" alt="<?= h($p['name']) ?>" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title mb-1"><?= h($p['name']) ?></h5>
                    <?php if (!empty($p['description'])): ?>
                        <p class="card-text text-muted small mb-3"><?= h($p['description']) ?></p>
                    <?php else: ?>
                        <p class="card-text text-muted small mb-3">Quality PC component</p>
                    <?php endif; ?>

                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="price">₱<?= h($p['price']) ?></div>
                            <div class="text-muted small">Stock: <?= h($p['stock']) ?></div>
                        </div>
                        <form method="post" class="d-flex align-items-center gap-2">
                            <input type="hidden" name="product_id" value="<?= h($p['id']) ?>">
                            <input class="form-control form-control-sm" type="number" name="quantity" min="1" value="1" style="width: 90px;">
                            <button class="btn btn-primary btn-sm" type="submit" name="add_to_cart" <?= (!$user || $user['role'] === 'guest') ? 'disabled' : '' ?>>Add</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
