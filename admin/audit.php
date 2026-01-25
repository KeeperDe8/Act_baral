<?php
require_once __DIR__ . '/../partials/header.php';
require_role('admin');

$pdo = db();
$logs = $pdo->query("SELECT a.*, u.username FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.id DESC LIMIT 200")->fetchAll();
?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Audit Logs</h2>
        <div class="text-muted">Last 200 security and activity events</div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>IP</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= h($log['username'] ?? 'System') ?></td>
                        <td><?= h($log['action']) ?></td>
                        <td><?= h($log['details']) ?></td>
                        <td><?= h($log['ip_address']) ?></td>
                        <td><?= h($log['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
