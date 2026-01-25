<?php
require_once __DIR__ . '/partials/header.php';

$email = trim($_GET['email'] ?? '');
$email = $email !== '' ? $email : trim($_SESSION['pending_email'] ?? '');
$message = '';
$error = '';

if (is_post()) {
    $email = trim($_POST['email'] ?? '');
    $email = $email !== '' ? $email : trim($_SESSION['pending_email'] ?? '');
    $codeRaw = (string)($_POST['code'] ?? '');
    // Normalize common copy/paste formats like "123 456" or "123-456"
    $code = preg_replace('/\D+/', '', $codeRaw);

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } elseif ($code === '' || strlen($code) < 4) {
        $error = 'Please enter your OTP code.';
    } else {
    $pdo = db();

    // Accept any matching unverified OTP for this email; doesn't require "latest".
    $stmt = $pdo->prepare("SELECT u.id AS user_id, o.id AS otp_id, o.code, o.expires_at
        FROM users u
        JOIN otp_codes o ON o.user_id = u.id
        WHERE u.email = :e AND o.code = :c AND o.verified_at IS NULL
        ORDER BY o.id DESC LIMIT 1");
    $stmt->execute(['e' => $email, 'c' => $code]);
    $row = $stmt->fetch();

    if (!$row) {
        $error = 'Invalid OTP.';
    } elseif (strtotime($row['expires_at']) < time()) {
        $error = 'OTP expired.';
    } else {
        $pdo->prepare("UPDATE otp_codes SET verified_at = :v WHERE id = :id")
            ->execute(['v' => date('Y-m-d H:i:s'), 'id' => $row['otp_id']]);
        $pdo->prepare("UPDATE users SET status = 'active' WHERE id = :id")
            ->execute(['id' => $row['user_id']]);
        audit_log($row['user_id'], 'otp_verified', 'Email verified');
        unset($_SESSION['pending_email'], $_SESSION['pending_user_id']);
        $message = 'Email verified. You can now login.';
    }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Verify OTP</h2>
                <?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
                <form method="post" class="vstack gap-3">
                    <div>
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" value="<?= h($email) ?>" required>
                    </div>
                    <div>
                        <label class="form-label">OTP Code</label>
                        <input class="form-control" type="text" name="code" required>
                        <div class="form-text">Check your email inbox (or email_outbox table).</div>
                    </div>
                    <button class="btn btn-primary" type="submit">Verify</button>
                    <a class="btn btn-link p-0" href="<?= h(url('login.php')) ?>">Back to login</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
