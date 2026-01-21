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

<h2>Staff Management</h2>
<?php if ($message): ?><div class="notice"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>

<div class="grid-2">
    <div class="card">
        <h3>Create Staff User</h3>
        <form method="post">
            <div class="grid-2">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" required>
                </div>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <input type="submit" name="create_staff" value="Create">
        </form>
    </div>

    <div class="card">
        <h3>Existing Staff Users</h3>
        <table class="table-compact">
    <thead>
        <tr>
            <th>Username</th>
            <th>Email</th>
            <th>Status</th>
            <th>Edit</th>
            <th>Reset Password</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($staff as $s): ?>
        <tr>
            <td><?= h($s['username']) ?></td>
            <td><?= h($s['email']) ?></td>
            <td><span class="badge <?= h($s['status']) ?>"><?= h($s['status']) ?></span></td>
            <td>
                <form method="post">
                    <input type="hidden" name="user_id" value="<?= h($s['id']) ?>">
                    <div class="grid-2">
                        <input type="text" name="username" value="<?= h($s['username']) ?>" required>
                        <input type="email" name="email" value="<?= h($s['email']) ?>" required>
                    </div>
                    <select name="status">
                        <option value="active" <?= $s['status'] === 'active' ? 'selected' : '' ?>>active</option>
                        <option value="disabled" <?= $s['status'] === 'disabled' ? 'selected' : '' ?>>disabled</option>
                        <option value="pending" <?= $s['status'] === 'pending' ? 'selected' : '' ?>>pending</option>
                    </select>
                    <button type="submit" name="update_staff">Update</button>
                </form>
            </td>
            <td>
                <form method="post">
                    <input type="hidden" name="user_id" value="<?= h($s['id']) ?>">
                    <input type="password" name="new_password" placeholder="New password" required>
                    <button type="submit" name="reset_password">Reset</button>
                </form>
            </td>
            <td>
                <form method="post">
                    <input type="hidden" name="user_id" value="<?= h($s['id']) ?>">
                    <button type="submit" name="delete_staff" class="secondary">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
