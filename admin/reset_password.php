<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/email.php';
set_page_cache_control('admin');

$token = trim($_GET['token'] ?? '');
$error = '';
$success = '';

$adminData = null;
if (!empty($token)) {
    $adminData = verify_password_reset_token($token);
    if (!$adminData) {
        $error = 'Password reset link is invalid or has expired.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($token)) {
    verify_csrf();

    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($newPassword)) {
        $error = 'Password cannot be empty.';
    } elseif (strlen($newPassword) < 12) {
        $error = 'Password must be at least 12 characters.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (!$adminData) {
        $error = 'Invalid or expired reset token.';
    } else {
        // Consume the token and update the password in one transaction so
        // concurrent submissions cannot reuse the same reset link.
        $pdo = db();
        try {
            $pdo->beginTransaction();

            $consume = $pdo->prepare(
                'UPDATE password_reset_tokens
                 SET used_at = NOW()
                 WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()'
            );
            $consume->execute([hash('sha256', $token)]);

            if ($consume->rowCount() !== 1) {
                $pdo->rollBack();
                $error = 'Invalid or expired reset token. Please request a new link.';
                $adminData = null;
            } else {
                $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                $update = $pdo->prepare(
                    'UPDATE admin_users SET password_hash = ?, updated_at = NOW() WHERE id = ?'
                );
                $update->execute([$passwordHash, (int) $adminData['admin_user_id']]);

                // Invalidate any other outstanding links for this account.
                $invalidate = $pdo->prepare(
                    'UPDATE password_reset_tokens
                     SET used_at = NOW()
                     WHERE admin_user_id = ? AND used_at IS NULL'
                );
                $invalidate->execute([(int) $adminData['admin_user_id']]);

                $pdo->commit();

                try {
                    audit_log('password_reset', 'admin_user', (int) $adminData['admin_user_id']);
                } catch (Throwable $auditError) {
                    error_log('Failed to record password reset audit event: ' . $auditError->getMessage());
                }

                $success = 'Password has been reset successfully. You can now log in with your new password.';
                $adminData = null;
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('DEVSMW password reset failed: ' . $e->getMessage());
            $error = 'Failed to update password. Please request a new reset link.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Reset Password - DEVSMW Admin</title>
    <link rel="stylesheet" href="<?= e(asset('assets/app.css')) ?>">
</head>
<body class="auth-bg">
<div class="auth-container">
    <div class="auth-card">
        <h1>Reset Password</h1>
        <p class="subtitle">Enter your new password below</p>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert success"><?= e($success) ?></div>
            <div class="footer-links">
                <a href="<?= e(site_url('admin/login.php')) ?>">Go to login</a>
            </div>
        <?php elseif ($adminData): ?>
            <form method="post">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" value="<?= e($adminData['username']) ?>" disabled>
                </div>

                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required autocomplete="new-password">
                    <small>Minimum 12 characters. Use a mix of uppercase, lowercase, numbers, and symbols for security.</small>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password">
                </div>

                <button type="submit" class="button">Reset Password</button>
            </form>

            <div class="footer-links">
                <a href="<?= e(site_url('admin/login.php')) ?>">Back to login</a>
            </div>
        <?php else: ?>
            <div class="alert error">
                <?php if (empty($token)): ?>
                    No reset token provided. <a href="<?= e(site_url('admin/forgot_password.php')) ?>">Request a password reset</a>
                <?php else: ?>
                    Invalid or expired password reset link. <a href="<?= e(site_url('admin/forgot_password.php')) ?>">Request a new reset link</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
