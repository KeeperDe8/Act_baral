<?php
require_once __DIR__ . '/../partials/header.php';
require_role('admin');

$pdo = db();
$stats = $pdo->query("SELECT
    (SELECT COUNT(*) FROM users) AS users_total,
    (SELECT COUNT(*) FROM users WHERE role = 'regular') AS customers_total,
    (SELECT COUNT(*) FROM users WHERE role = 'staff') AS staff_total,
    (SELECT COUNT(*) FROM orders) AS orders_total,
    (SELECT COUNT(*) FROM orders WHERE status = 'pending') AS orders_pending,
    (SELECT COUNT(*) FROM orders WHERE status = 'approved') AS orders_approved,
    (SELECT COUNT(*) FROM orders WHERE status = 'shipped') AS orders_shipped,
    (SELECT COALESCE(SUM(total),0) FROM orders) AS revenue_total
")->fetch();

$recentOrders = $pdo->query("SELECT o.*, u.email
    FROM orders o
    JOIN users u ON u.id = o.user_id
    ORDER BY o.id DESC
    LIMIT 10")->fetchAll();
?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Admin Dashboard</h2>
        <div class="text-muted">Overview of users and orders</div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-6 col-lg-3">
        <a class="card text-decoration-none" href="<?= h(url('admin/users.php')) ?>">
            <div class="card-body">
                <div class="text-muted small">Manage</div>
                <div class="fw-semibold">Staff Accounts</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a class="card text-decoration-none" href="<?= h(url('admin/inventory.php')) ?>">
            <div class="card-body">
                <div class="text-muted small">View</div>
                <div class="fw-semibold">Inventory</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a class="card text-decoration-none" href="<?= h(url('admin/customers.php')) ?>">
            <div class="card-body">
                <div class="text-muted small">Manage</div>
                <div class="fw-semibold">Customer Accounts</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a class="card text-decoration-none" href="<?= h(url('admin/purchases.php')) ?>">
            <div class="card-body">
                <div class="text-muted small">View</div>
                <div class="fw-semibold">All Orders</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a class="card text-decoration-none" href="<?= h(url('admin/audit.php')) ?>">
            <div class="card-body">
                <div class="text-muted small">Review</div>
                <div class="fw-semibold">Audit Logs</div>
            </div>
        </a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Total Users</div>
            <div class="h3 mb-0"><?= h($stats['users_total']) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Customers</div>
            <div class="h3 mb-0"><?= h($stats['customers_total']) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Staff</div>
            <div class="h3 mb-0"><?= h($stats['staff_total']) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Orders (Total)</div>
            <div class="h3 mb-0"><?= h($stats['orders_total']) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Pending Orders</div>
            <div class="h3 mb-0"><?= h($stats['orders_pending']) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted small">Revenue (All)</div>
            <div class="h3 mb-0">₱<?= h(number_format((float)$stats['revenue_total'], 2)) ?></div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="fw-semibold">Recent Orders</div>
        <a class="btn btn-sm btn-outline-primary" href="<?= h(url('admin/purchases.php')) ?>">View all</a>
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
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recentOrders as $o): ?>
                    <tr>
                        <td><?= h($o['id']) ?></td>
                        <td><?= h($o['email']) ?></td>
                        <td><?= h($o['status']) ?></td>
                        <td>₱<?= h($o['total']) ?></td>
                        <td><?= h($o['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
