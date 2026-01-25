<?php
require_once __DIR__ . '/../partials/header.php';
require_role('admin');

$pdo = db();
$message = '';
$error = '';

if (is_post() && isset($_POST['update_customer'])) {
    $userId = (int)($_POST['user_id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $status = $_POST['status'] ?? 'active';

    if ($userId <= 0 || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid customer data.';
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username = :u, email = :e, status = :s WHERE id = :id AND role = 'regular'");
        $stmt->execute([
            'u' => $username,
            'e' => $email,
            's' => $status,
            'id' => $userId,
        ]);
        audit_log($_SESSION['user']['id'], 'customer_updated', 'Updated customer user ' . $userId);
        $message = 'Customer updated.';
    }
}

if (is_post() && isset($_POST['reset_customer_password'])) {
    $userId = (int)($_POST['user_id'] ?? 0);
    $newPassword = (string)($_POST['new_password'] ?? '');

    if ($userId <= 0 || strlen($newPassword) < 6) {
        $error = 'Password too short.';
    } else {
        set_user_password($userId, $newPassword);
        audit_log($_SESSION['user']['id'], 'customer_password_reset', 'Reset customer password for user ' . $userId);
        $message = 'Customer password reset.';
    }
}

$customers = $pdo->query("SELECT u.id, u.username, u.email, u.status, u.created_at,
        (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS orders_count
    FROM users u
    WHERE u.role = 'regular'
    ORDER BY u.id DESC")->fetchAll();
?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Customer Management</h2>
        <div class="text-muted">Enable/disable accounts and reset passwords</div>
    </div>
</div>

<?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

<div class="card">
    <div class="card-body">
        <?php if (!$customers): ?>
            <div class="text-muted">No customer accounts found.</div>
        <?php else: ?>
            <div class="accordion" id="customersAccordion">
                <?php foreach ($customers as $idx => $c):
                    $collapseId = 'collapseCustomer' . $c['id'];
                    $headingId = 'headingCustomer' . $c['id'];
                ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="<?= h($headingId) ?>">
                            <button class="accordion-button <?= $idx === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= h($collapseId) ?>" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>" aria-controls="<?= h($collapseId) ?>">
                                <div class="d-flex flex-wrap align-items-center gap-2 w-100">
                                    <span class="fw-semibold"><?= h($c['username']) ?></span>
                                    <span class="text-muted">(<?= h($c['email']) ?>)</span>
                                    <span class="text-muted">• Orders: <?= h($c['orders_count']) ?></span>
                                    <span class="ms-auto">
                                        <?php if ($c['status'] === 'active'): ?>
                                            <span class="badge text-bg-success">active</span>
                                        <?php elseif ($c['status'] === 'pending'): ?>
                                            <span class="badge text-bg-warning">pending</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-secondary">disabled</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </button>
                        </h2>
                        <div id="<?= h($collapseId) ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" aria-labelledby="<?= h($headingId) ?>" data-bs-parent="#customersAccordion">
                            <div class="accordion-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <form method="post" class="row g-2 align-items-end">
                                            <input type="hidden" name="user_id" value="<?= h($c['id']) ?>">
                                            <div class="col-12 col-md-4">
                                                <label class="form-label">Username</label>
                                                <input class="form-control" type="text" name="username" value="<?= h($c['username']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-5">
                                                <label class="form-label">Email</label>
                                                <input class="form-control" type="email" name="email" value="<?= h($c['email']) ?>" required>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label class="form-label">Status</label>
                                                <select class="form-select" name="status">
                                                    <option value="active" <?= $c['status'] === 'active' ? 'selected' : '' ?>>active</option>
                                                    <option value="disabled" <?= $c['status'] === 'disabled' ? 'selected' : '' ?>>disabled</option>
                                                    <option value="pending" <?= $c['status'] === 'pending' ? 'selected' : '' ?>>pending</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <button class="btn btn-outline-primary" type="submit" name="update_customer">Save changes</button>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="col-12">
                                        <form method="post" class="row g-2 align-items-end">
                                            <input type="hidden" name="user_id" value="<?= h($c['id']) ?>">
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">New password</label>
                                                <input class="form-control" type="password" name="new_password" required>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <button class="btn btn-outline-warning" type="submit" name="reset_customer_password">Reset password</button>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="col-12">
                                        <div class="text-muted small">Created: <?= h($c['created_at']) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
