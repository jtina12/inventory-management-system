<?php
require_once __DIR__ . '/../config/auth.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ../dashboard/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            audit($conn, (int)$user['id'], 'LOGIN', 'users', (int)$user['id'], 'Successful login');
            header('Location: ../dashboard/index.php');
            exit;
        }

        if ($user) {
            audit($conn, (int)$user['id'], 'LOGIN_FAILED', 'users', (int)$user['id'], 'Failed login attempt');
        }
        $error = 'Invalid username or password.';
    }
}
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in | Inventory Manager</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="auth-page">
<main class="auth-card">
    <div class="brand-mark">IM</div>
    <h1>Inventory Manager</h1>
    <p class="muted">Inventory control and reporting.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Username<input name="username" autocomplete="username" required maxlength="50"></label>
        <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
        <button class="btn primary full" type="submit">Sign in</button>
    </form>
    <p class="center muted">No account? <a href="register.php">Create one</a></p>
</main>
</body>
</html>
