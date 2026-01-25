<?php
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/lib/mailer.php';

$message = '';
$error = '';

if (is_post()) {
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email.';
    } elseif ($username === '' || $firstName === '' || $lastName === '') {
        $error = 'All fields are required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $result = register_regular_user($email, $username, $firstName, $lastName, $password);
        if (!$result['ok']) {
            $error = $result['message'];
        } else {
            // 6-digit OTP (keeps leading zeros if ever generated)
            $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $pdo = db();
            $stmt = $pdo->prepare("INSERT INTO otp_codes (user_id, code, expires_at, created_at) VALUES (:u, :c, :e, :t)");
            $stmt->execute([
                'u' => $result['user_id'],
                'c' => $code,
                'e' => date('Y-m-d H:i:s', time() + 10 * 60),
                't' => date('Y-m-d H:i:s'),
            ]);

            $body = '<p>Your OTP code is:</p><h2 style="letter-spacing:2px;">' . h($code) . '</h2><p>This code expires in 10 minutes.</p>';
            send_email($email, 'Your OTP Code', $body);
            $message = 'OTP sent. Please verify.';
            // Keep pending email/user in session to prevent typos on verify page
            $_SESSION['pending_email'] = $email;
            $_SESSION['pending_user_id'] = (int)$result['user_id'];
            redirect('verify_otp.php?email=' . urlencode($email));
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h4 mb-1">Create Account</h2>
                <div class="text-muted mb-3">We’ll send a one-time OTP to verify your email.</div>
                <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
                <form method="post" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">First Name</label>
                        <input class="form-control" type="text" name="first_name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name</label>
                        <input class="form-control" type="text" name="last_name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Username</label>
                        <input class="form-control" type="text" name="username" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" id="password" required>
                        <div class="password-meter">
                            <div class="password-strength" id="passwordStrengthBar"></div>
                        </div>
                        <div class="strength-text" id="passwordStrengthText">Enter a password</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <input class="form-control" type="password" name="confirm_password" required>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Register</button>
                        <a class="btn btn-outline-secondary" href="<?= h(url('login.php')) ?>">Back to login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var pwd = document.getElementById('password');
    var bar = document.getElementById('passwordStrengthBar');
    var text = document.getElementById('passwordStrengthText');
    if (!pwd || !bar || !text) return;

    function scorePassword(p) {
        var score = 0;
        if (!p) return 0;
        if (p.length >= 8) score++;
        if (/[0-9]/.test(p)) score++;
        if (/[a-z]/.test(p) && /[A-Z]/.test(p)) score++;
        if (/[^A-Za-z0-9]/.test(p)) score++;
        return score;
    }

    function updateMeter() {
        var val = pwd.value || '';
        var s = scorePassword(val);
        var width = (s / 4) * 100;
        bar.style.width = width + '%';

        if (s === 0) {
            bar.style.backgroundColor = '#e5e7eb';
            text.textContent = 'Enter a password';
        } else if (s === 1) {
            bar.style.backgroundColor = '#ef4444';
            text.textContent = 'Weak';
        } else if (s === 2) {
            bar.style.backgroundColor = '#f59e0b';
            text.textContent = 'Fair';
        } else if (s === 3) {
            bar.style.backgroundColor = '#22c55e';
            text.textContent = 'Good';
        } else {
            bar.style.backgroundColor = '#16a34a';
            text.textContent = 'Strong';
        }
    }

    pwd.addEventListener('input', updateMeter);
});
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
