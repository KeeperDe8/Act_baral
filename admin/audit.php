<?php
require_once __DIR__ . '/../partials/header.php';
require_role('admin');

$pdo = db();
$logs = $pdo->query("SELECT a.*, u.username FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.id DESC LIMIT 200")->fetchAll();
?>

<h2>Audit Logs</h2>
<table>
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

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
