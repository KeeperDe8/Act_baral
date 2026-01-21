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
            $code = (string)random_int(100000, 999999);
            $pdo = db();
            $stmt = $pdo->prepare("INSERT INTO otp_codes (user_id, code, expires_at, created_at) VALUES (:u, :c, :e, :t)");
            $stmt->execute([
                'u' => $result['user_id'],
                'c' => $code,
                'e' => date('Y-m-d H:i:s', time() + 10 * 60),
                't' => date('Y-m-d H:i:s'),
            ]);

            send_email($email, 'Your OTP Code', 'Your OTP code is: ' . $code);
            $message = 'OTP sent. Please verify.';
            redirect('verify_otp.php?email=' . urlencode($email));
        }
    }
}
?>

<div class="card">
    <h2>Create Account</h2>
    <?php if ($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>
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

        <div class="grid-2">
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="password" required>
                <div class="password-meter">
                    <div class="password-strength" id="passwordStrengthBar"></div>
                </div>
                <div class="strength-text" id="passwordStrengthText">Enter a password</div>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>
        </div>

        <input type="submit" value="Register">
    </form>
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
