<?php
require_once __DIR__ . '/../partials/header.php';
require_role('admin');

$pdo = db();
$message = '';
$error = '';

if (is_post() && isset($_POST['create_staff'])) {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $firstName === '' || $lastName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Invalid input.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, first_name, last_name, password_hash, role, status, failed_attempts, lock_until, created_at)
            VALUES (:u, :e, :f, :l, :p, 'staff', 'active', 0, NULL, :c)");
        $stmt->execute([
            'u' => $username,
            'e' => $email,
            'f' => $firstName,
            'l' => $lastName,
            'p' => $hash,
            'c' => date('Y-m-d H:i:s'),
        ]);
        audit_log($_SESSION['user']['id'], 'staff_created', 'Created staff ' . $username);
        $message = 'Staff user created.';
    }
}

if (is_post() && isset($_POST['reset_password'])) {
    $userId = (int)$_POST['user_id'];
    $newPassword = $_POST['new_password'] ?? '';
    if (strlen($newPassword) < 6) {
        $error = 'Password too short.';
    } else {
        set_user_password($userId, $newPassword);
        audit_log($_SESSION['user']['id'], 'staff_password_reset', 'Reset staff password for user ' . $userId);
        $message = 'Password reset.';
    }
}

if (is_post() && isset($_POST['delete_staff'])) {
    $userId = (int)$_POST['user_id'];
    $pdo->prepare("DELETE FROM users WHERE id = :id AND role = 'staff'")->execute(['id' => $userId]);
    audit_log($_SESSION['user']['id'], 'staff_deleted', 'Deleted staff user ' . $userId);
    $message = 'Staff user deleted.';
}

if (is_post() && isset($_POST['update_staff'])) {
    $userId = (int)$_POST['user_id'];
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $status = $_POST['status'] ?? 'active';
    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid staff data.';
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username = :u, email = :e, status = :s WHERE id = :id AND role = 'staff'");
        $stmt->execute([
            'u' => $username,
            'e' => $email,
            's' => $status,
            'id' => $userId,
        ]);
        audit_log($_SESSION['user']['id'], 'staff_updated', 'Updated staff user ' . $userId);
        $message = 'Staff user updated.';
    }
}

$staff = $pdo->query("SELECT id, username, email, status FROM users WHERE role = 'staff' ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Staff Management</h2>
        <div class="text-muted">Admin can create, edit, reset, and delete staff accounts</div>
    </div>
</div>

<?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-header fw-semibold">Create Staff User</div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">First Name</label>
                        <input class="form-control" type="text" name="first_name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name</label>
                        <input class="form-control" type="text" name="last_name" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Username</label>
                        <input class="form-control" type="text" name="username" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" required>
                        <div class="form-text">Minimum 6 characters.</div>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit" name="create_staff">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header fw-semibold">Existing Staff Users</div>
            <div class="card-body">
                <?php if (!$staff): ?>
                    <div class="text-muted">No staff accounts found.</div>
                <?php else: ?>
                    <div class="accordion" id="staffAccordion">
                        <?php foreach ($staff as $idx => $s): $collapseId = 'collapseStaff' . $s['id']; $headingId = 'headingStaff' . $s['id']; ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="<?= h($headingId) ?>">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= h($collapseId) ?>" aria-expanded="false" aria-controls="<?= h($collapseId) ?>">
                                        <div class="d-flex flex-wrap align-items-center gap-2 w-100">
                                            <span class="fw-semibold"><?= h($s['username']) ?></span>
                                            <span class="text-muted">(<?= h($s['email']) ?>)</span>
                                            <span class="ms-auto">
                                                <?php if ($s['status'] === 'active'): ?>
                                                    <span class="badge text-bg-success">active</span>
                                                <?php elseif ($s['status'] === 'pending'): ?>
                                                    <span class="badge text-bg-warning">pending</span>
                                                <?php else: ?>
                                                    <span class="badge text-bg-secondary">disabled</span>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="<?= h($collapseId) ?>" class="accordion-collapse collapse" aria-labelledby="<?= h($headingId) ?>" data-bs-parent="#staffAccordion">
                                    <div class="accordion-body">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <form method="post" class="row g-2 align-items-end">
                                                    <input type="hidden" name="user_id" value="<?= h($s['id']) ?>">
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label">Username</label>
                                                        <input class="form-control" type="text" name="username" value="<?= h($s['username']) ?>" required>
                                                    </div>
                                                    <div class="col-12 col-md-5">
                                                        <label class="form-label">Email</label>
                                                        <input class="form-control" type="email" name="email" value="<?= h($s['email']) ?>" required>
                                                    </div>
                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label">Status</label>
                                                        <select class="form-select" name="status">
                                                            <option value="active" <?= $s['status'] === 'active' ? 'selected' : '' ?>>active</option>
                                                            <option value="disabled" <?= $s['status'] === 'disabled' ? 'selected' : '' ?>>disabled</option>
                                                            <option value="pending" <?= $s['status'] === 'pending' ? 'selected' : '' ?>>pending</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 d-flex gap-2">
                                                        <button class="btn btn-outline-primary" type="submit" name="update_staff">Save changes</button>
                                                    </div>
                                                </form>
                                            </div>

                                            <div class="col-12">
                                                <form method="post" class="row g-2 align-items-end">
                                                    <input type="hidden" name="user_id" value="<?= h($s['id']) ?>">
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label">New password</label>
                                                        <input class="form-control" type="password" name="new_password" required>
                                                    </div>
                                                    <div class="col-12 col-md-6 d-flex gap-2">
                                                        <button class="btn btn-outline-warning" type="submit" name="reset_password">Reset password</button>
                                                    </div>
                                                </form>
                                            </div>

                                            <div class="col-12">
                                                <form method="post" onsubmit="return confirm('Delete this staff user?');">
                                                    <input type="hidden" name="user_id" value="<?= h($s['id']) ?>">
                                                    <button class="btn btn-outline-danger" type="submit" name="delete_staff">Delete staff</button>
                                                </form>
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
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
