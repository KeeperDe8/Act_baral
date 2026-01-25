<?php
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/lib/shop.php';

require_login();
$user = current_user();

if (!$user || ($user['role'] ?? '') !== 'regular') {
	http_response_code(403);
	echo 'Forbidden';
	exit;
}

$pdo = db();

// Fetch orders + items in one query, then group in PHP
$stmt = $pdo->prepare("SELECT
		o.id AS order_id,
		o.status,
		o.total,
		o.created_at,
		o.approved_at,
		o.approved_by,
		p.name AS product_name,
		oi.quantity,
		oi.price
	FROM orders o
	JOIN order_items oi ON oi.order_id = o.id
	JOIN products p ON p.id = oi.product_id
	WHERE o.user_id = :u
	ORDER BY o.id DESC, oi.id ASC");
$stmt->execute(['u' => $user['id']]);
$rows = $stmt->fetchAll();

$orders = [];
foreach ($rows as $r) {
	$id = (int)$r['order_id'];
	if (!isset($orders[$id])) {
		$orders[$id] = [
			'id' => $id,
			'status' => $r['status'],
			'total' => $r['total'],
			'created_at' => $r['created_at'],
			'approved_at' => $r['approved_at'],
			'approved_by' => $r['approved_by'],
			'items' => [],
		];
	}
	$orders[$id]['items'][] = [
		'name' => $r['product_name'],
		'quantity' => (int)$r['quantity'],
		'price' => $r['price'],
		'line_total' => (float)$r['price'] * (int)$r['quantity'],
	];
}

$orders = array_values($orders);
?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
	<div>
		<h2 class="mb-0">My Orders</h2>
		<div class="text-muted">Track your purchases and shipment status</div>
	</div>
	<a class="btn btn-outline-primary" href="<?= h(url('index.php')) ?>">Continue Shopping</a>
</div>

<?php if (!$orders): ?>
	<div class="card">
		<div class="card-body">
			<div class="alert alert-info mb-0">No orders yet. Add parts to cart and checkout.</div>
		</div>
	</div>
<?php else: ?>
	<div class="accordion" id="ordersAccordion">
		<?php foreach ($orders as $idx => $o):
			$collapseId = 'collapseOrder' . $o['id'];
			$headingId = 'headingOrder' . $o['id'];
		?>
			<div class="accordion-item">
				<h2 class="accordion-header" id="<?= h($headingId) ?>">
					<button class="accordion-button <?= $idx === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= h($collapseId) ?>" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>" aria-controls="<?= h($collapseId) ?>">
						<div class="d-flex flex-wrap align-items-center gap-2 w-100">
							<span class="fw-semibold">Order #<?= h((string)$o['id']) ?></span>
							<span class="text-muted">₱<?= h(number_format((float)$o['total'], 2)) ?></span>
							<span class="text-muted">• <?= h($o['created_at']) ?></span>
							<span class="ms-auto">
								<?php if ($o['status'] === 'pending'): ?>
									<span class="badge text-bg-warning">pending</span>
								<?php elseif ($o['status'] === 'approved'): ?>
									<span class="badge text-bg-info">approved</span>
								<?php else: ?>
									<span class="badge text-bg-success">shipped</span>
								<?php endif; ?>
							</span>
						</div>
					</button>
				</h2>
				<div id="<?= h($collapseId) ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" aria-labelledby="<?= h($headingId) ?>" data-bs-parent="#ordersAccordion">
					<div class="accordion-body">
						<div class="table-responsive">
							<table class="table table-striped align-middle mb-0">
								<thead>
									<tr>
										<th>Item</th>
										<th class="text-end">Price</th>
										<th class="text-end">Qty</th>
										<th class="text-end">Total</th>
									</tr>
								</thead>
								<tbody>
								<?php foreach ($o['items'] as $it): ?>
									<tr>
										<td><?= h($it['name']) ?></td>
										<td class="text-end">₱<?= h(number_format((float)$it['price'], 2)) ?></td>
										<td class="text-end"><?= h((string)$it['quantity']) ?></td>
										<td class="text-end">₱<?= h(number_format((float)$it['line_total'], 2)) ?></td>
									</tr>
								<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
