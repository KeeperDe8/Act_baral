<?php
require_once __DIR__ . '/partials/header.php';

$message = '';
$error = '';

// If already logged in, send user to the right landing page
$user = current_user();
if ($user) {
    if (($user['role'] ?? '') === 'admin') {
        redirect('admin/dashboard.php');
    } elseif (($user['role'] ?? '') === 'staff') {
        redirect('staff/dashboard.php');
    } else {
        redirect('index.php');
    }
}

if (is_post()) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $result = login_user($username, $password);
    if ($result['ok']) {
        $user = current_user();
        if (($user['role'] ?? '') === 'admin') {
            redirect('admin/dashboard.php');
        } elseif (($user['role'] ?? '') === 'staff') {
            redirect('staff/dashboard.php');
        }
        redirect('index.php');
    } else {
        $error = $result['message'];
    }
}
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Login</h2>
                <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
                <form method="post" class="vstack gap-3">
                    <div>
                        <label class="form-label">Username or Email</label>
                        <input class="form-control" type="text" name="username" required>
                    </div>
                    <div>
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Login</button>
                </form>
                <div class="text-muted small mt-3">
                    No account? <a href="<?= h(url('register.php')) ?>">Register & verify OTP</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
