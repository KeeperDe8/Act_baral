<?php
require_once __DIR__ . '/../partials/header.php';
require_roles(['staff','admin']);

$pdo = db();
$customers = $pdo->query("SELECT u.id, u.username, u.email, u.status, u.created_at,
        (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS orders_count
    FROM users u
    WHERE u.role = 'regular'
    ORDER BY u.id DESC")->fetchAll();
?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Customers</h2>
        <div class="text-muted">View customer accounts and order activity</div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Orders</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($customers as $c): ?>
                    <tr>
                        <td><?= h($c['username']) ?></td>
                        <td><?= h($c['email']) ?></td>
                        <td>
                            <?php if ($c['status'] === 'active'): ?>
                                <span class="badge text-bg-success">active</span>
                            <?php elseif ($c['status'] === 'pending'): ?>
                                <span class="badge text-bg-warning">pending</span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">disabled</span>
                            <?php endif; ?>
                        </td>
                        <td><?= h($c['orders_count']) ?></td>
                        <td><?= h($c['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
