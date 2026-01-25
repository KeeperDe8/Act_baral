<?php
require_once __DIR__ . '/../partials/header.php';
require_roles(['staff','admin']);

$pdo = db();
$stats = $pdo->query("SELECT
    (SELECT COUNT(*) FROM orders) AS orders_total,
    (SELECT COUNT(*) FROM orders WHERE status = 'pending') AS orders_pending,
    (SELECT COUNT(*) FROM orders WHERE status = 'approved') AS orders_approved,
    (SELECT COUNT(*) FROM orders WHERE status = 'shipped') AS orders_shipped,
    (SELECT COUNT(*) FROM products) AS products_total,
    (SELECT COUNT(*) FROM products WHERE stock <= 5) AS low_stock
")->fetch();

$recentOrders = $pdo->query("SELECT o.*, u.email
    FROM orders o
    JOIN users u ON u.id = o.user_id
    ORDER BY o.id DESC
    LIMIT 10")->fetchAll();

$lowStockProducts = $pdo->query("SELECT id, name, stock FROM products WHERE stock <= 5 ORDER BY stock ASC, id DESC LIMIT 10")->fetchAll();
?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Staff Dashboard</h2>
        <div class="text-muted">Manage products and fulfill orders</div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Pending</div>
            <div class="h3 mb-0"><?= h($stats['orders_pending']) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Approved</div>
            <div class="h3 mb-0"><?= h($stats['orders_approved']) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Shipped</div>
            <div class="h3 mb-0"><?= h($stats['orders_shipped']) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Low Stock (≤5)</div>
            <div class="h3 mb-0"><?= h($stats['low_stock']) ?></div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="fw-semibold">Recent Orders</div>
                <a class="btn btn-sm btn-outline-primary" href="<?= h(url('staff/purchases.php')) ?>">Open orders</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($recentOrders as $o): ?>
                            <tr>
                                <td><?= h($o['id']) ?></td>
                                <td><?= h($o['email']) ?></td>
                                <td><?= h($o['status']) ?></td>
                                <td>₱<?= h($o['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="fw-semibold">Low Stock</div>
                <a class="btn btn-sm btn-outline-primary" href="<?= h(url('staff/products.php')) ?>">Manage products</a>
            </div>
            <div class="card-body">
                <?php if (!$lowStockProducts): ?>
                    <div class="text-muted">No low-stock items.</div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($lowStockProducts as $p): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><?= h($p['name']) ?></span>
                                <span class="badge text-bg-warning"><?= h($p['stock']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
