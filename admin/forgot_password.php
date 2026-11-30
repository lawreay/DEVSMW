<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/email.php';
set_page_cache_control('admin');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));

    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid username and email address.';
    } else {
        // Always return the same response so account existence is not disclosed.
        $stmt = db()->prepare(
            'SELECT id, username, email
             FROM admin_users
             WHERE username = ? AND is_active = 1
             LIMIT 1'
        );
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if (
            $admin
            && !empty($admin['email'])
            && hash_equals(strtolower($admin['email']), $email)
        ) {
            $rateLimit = db()->prepare(
                'SELECT COUNT(*)
                 FROM password_reset_tokens
                 WHERE admin_user_id = ?
                   AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)'
            );
            $rateLimit->execute([(int) $admin['id']]);

            // Limit reset emails to three requests per account per hour.
            if ((int) $rateLimit->fetchColumn() < 3) {
                $resetToken = generate_password_reset_token((int) $admin['id']);

                if ($resetToken !== '' && !send_password_reset_email($admin['username'], $admin['email'], $resetToken)) {
                    error_log('DEVSMW password reset email could not be sent for admin #' . (int) $admin['id']);
                }
            }
        }

        $success = 'If the username and recovery email match an active account, a password reset link will be sent.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Forgot Password - DEVSMW Admin</title>
    <link rel="stylesheet" href="<?= e(asset('assets/app.css')) ?>">
</head>
<body class="auth-bg">
<div class="auth-container">
    <div class="auth-card">
        <h1>Forgot Password</h1>
        <p class="subtitle">Enter your credentials to receive a password reset link</p>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert success"><?= e($success) ?></div>
            <p class="auth-footer-note">
                <a href="<?= e(site_url('admin/login.php')) ?>">Back to login</a>
            </p>
        <?php else: ?>
            <form method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required autocomplete="email">
                </div>

                <button type="submit" class="button">Send Reset Link</button>
            </form>

            <div class="footer-links">
                <a href="<?= e(site_url('admin/login.php')) ?>">Back to login</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
