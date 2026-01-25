<?php
require_once __DIR__ . '/../partials/header.php';
require_role('admin');

$pdo = db();
$products = $pdo->query("SELECT id, name, price, stock, updated_at FROM products ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Inventory</h2>
        <div class="text-muted">Product list and stock overview</div>
    </div>
    <a class="btn btn-outline-primary" href="<?= h(url('staff/products.php')) ?>">Manage products</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!$products): ?>
            <div class="text-muted">No products found.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:72px;">Image</th>
                            <th>Product</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Stock</th>
                            <th class="text-end">Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <img src="<?= h(product_image_url($p)) ?>" alt="<?= h($p['name']) ?>" style="width:56px;height:40px;object-fit:cover;border-radius:8px;" />
                            </td>
                            <td class="fw-semibold"><?= h($p['name']) ?></td>
                            <td class="text-end">₱<?= h(number_format((float)$p['price'], 2)) ?></td>
                            <td class="text-end"><?= h((string)$p['stock']) ?></td>
                            <td class="text-end text-muted small"><?= h((string)$p['updated_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
