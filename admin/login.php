<?php
require __DIR__ . '/../includes/bootstrap.php';
set_page_cache_control('admin');  // No caching for admin pages

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';

    // Count recent failures from this IP, including failures for this username.
    $attemptsQuery = db()->prepare(
        "SELECT
            COUNT(*) AS ip_attempts,
            COALESCE(SUM(
                CASE
                    WHEN JSON_UNQUOTE(JSON_EXTRACT(after_json, '$.username')) = ? THEN 1
                    ELSE 0
                END
            ), 0) AS username_attempts
         FROM audit_logs
         WHERE action = 'failed_login'
           AND ip_address = ?
           AND created_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)"
    );
    $attemptsQuery->execute([$username, $ipAddress]);
    $attempts = $attemptsQuery->fetch();

    if (
        (int) ($attempts['username_attempts'] ?? 0) >= 5
        || (int) ($attempts['ip_attempts'] ?? 0) >= 20
    ) {
        $error = 'Too many failed attempts. Please wait 15 minutes before trying again.';
    } else {
        $admin = find_admin_by_username($username);
        if ($admin && password_verify($password, $admin['password_hash'])) {
            login_admin($admin);
            audit_log('login', 'admin_user', (int) $admin['id']);
            redirect('dashboard.php');
        }

        audit_log('failed_login', 'admin_user', null, null, ['username' => $username]);
        $error = 'Invalid admin login.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login</title>
    <link rel="stylesheet" href="<?= e(asset('assets/app.css')) ?>">
    <style>
        .auth-card {
            max-width: 400px;
        }
        .auth-links {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .auth-links a {
            color: #007bff;
            text-decoration: none;
        }
        .auth-links a:hover {
            text-decoration: underline;
        }
        .auth-links span {
            color: #666;
            margin: 0 5px;
        }
    </style>
</head>
<body class="admin-bg">
<main class="auth-card">
    <h1>Admin Login</h1>
    <?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post" class="stack-form">
        <?= csrf_field() ?>
        <label>Username <input name="username" required autocomplete="username"></label>
        <label>Password <input name="password" type="password" required autocomplete="current-password"></label>
        <button type="submit">Sign in</button>
    </form>
    <div class="auth-links">
        <a href="<?= e(site_url('admin/forgot_password.php')) ?>">Forgot password?</a>
    </div>
</main>
</body>
</html>
