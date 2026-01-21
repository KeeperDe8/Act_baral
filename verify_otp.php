<?php
require_once __DIR__ . '/partials/header.php';

$email = trim($_GET['email'] ?? '');
$message = '';
$error = '';

if (is_post()) {
    $email = trim($_POST['email'] ?? '');
    $code = trim($_POST['code'] ?? '');
    $pdo = db();

    $stmt = $pdo->prepare("SELECT u.id AS user_id, o.id AS otp_id, o.code, o.expires_at
        FROM users u
        JOIN otp_codes o ON o.user_id = u.id
        WHERE u.email = :e AND o.verified_at IS NULL
        ORDER BY o.id DESC LIMIT 1");
    $stmt->execute(['e' => $email]);
    $row = $stmt->fetch();

    if (!$row) {
        $error = 'OTP not found.';
    } elseif ($row['code'] !== $code) {
        $error = 'Invalid OTP.';
    } elseif (strtotime($row['expires_at']) < time()) {
        $error = 'OTP expired.';
    } else {
        $pdo->prepare("UPDATE otp_codes SET verified_at = :v WHERE id = :id")
            ->execute(['v' => date('Y-m-d H:i:s'), 'id' => $row['otp_id']]);
        $pdo->prepare("UPDATE users SET status = 'active' WHERE id = :id")
            ->execute(['id' => $row['user_id']]);
        audit_log($row['user_id'], 'otp_verified', 'Email verified');
        $message = 'Email verified. You can now login.';
    }
}
?>

<h2>Verify OTP</h2>
<?php if ($message): ?><div class="notice"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>
<form method="post">
    <label>Email</label>
    <input type="email" name="email" value="<?= h($email) ?>" required>
    <label>OTP Code</label>
    <input type="text" name="code" required>
    <input type="submit" value="Verify">
</form>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
