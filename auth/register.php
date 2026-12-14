<?php
require_once __DIR__ . '/../config/auth.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ../dashboard/index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
        $error = 'Username must be 3–50 characters and use letters, numbers, dot, underscore or hyphen.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[\W_]/', $password)) {
        $error = 'Password must be at least 8 characters and include uppercase, lowercase, number and special character.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $error = 'Username is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'staff';
            $stmt = $conn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $username, $hash, $role);
            $stmt->execute();
            $success = 'Account created. You can now sign in.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create account | Inventory Manager</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="auth-page">
<main class="auth-card">
    <div class="brand-mark">IM</div><h1>Create account</h1><p class="muted">New accounts start with Staff permissions.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert success"><?= e($success) ?> <a href="login.php">Sign in</a></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Username<input name="username" required maxlength="50" autocomplete="username"></label>
        <label>Password<input type="password" name="password" required autocomplete="new-password"></label>
        <label>Confirm password<input type="password" name="confirm_password" required autocomplete="new-password"></label>
        <button class="btn primary full" type="submit">Create account</button>
    </form>
    <p class="center muted"><a href="login.php">Back to sign in</a></p>
</main>
</body>
</html>
