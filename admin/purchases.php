<?php
require_once __DIR__ . '/../partials/header.php';
require_role('admin');
require_once __DIR__ . '/../lib/shop.php';

$orders = get_orders();
?>

<h2>Purchase Records</h2>
<table>
    <thead>
        <tr>
            <th>Order #</th>
            <th>Buyer Email</th>
            <th>Status</th>
            <th>Total</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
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

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
