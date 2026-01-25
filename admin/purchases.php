<?php
require_once __DIR__ . '/../partials/header.php';
require_role('admin');
require_once __DIR__ . '/../lib/shop.php';

$orders = get_orders();
?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Orders</h2>
        <div class="text-muted">Purchase records (admin view)</div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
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
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
