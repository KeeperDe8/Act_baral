<?php
require_once __DIR__ . '/partials/header.php';

$message = '';
$error = '';

if (is_post()) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $result = login_user($username, $password);
    if ($result['ok']) {
        redirect('index.php');
    } else {
        $error = $result['message'];
    }
}
?>

<h2>Login</h2>
<?php if ($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>
<form method="post">
    <label>Username or Email</label>
    <input type="text" name="username" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <input type="submit" value="Login">
</form>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
