<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
set_page_cache_control('admin');

$error = '';
$stmt = db()->prepare('SELECT id, password_hash, email FROM admin_users WHERE id = ? LIMIT 1');
$stmt->execute([current_admin_id()]);
$admin = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'change_password';
    $currentPassword = $_POST['current_password'] ?? '';

    if (!$admin || !password_verify($currentPassword, $admin['password_hash'])) {
        $error = 'Current password is incorrect.';
    } elseif ($action === 'update_email') {
        $recoveryEmail = strtolower(trim($_POST['recovery_email'] ?? ''));

        if (!filter_var($recoveryEmail, FILTER_VALIDATE_EMAIL)) {
            $error = 'Enter a valid recovery email address.';
        } else {
            $update = db()->prepare('UPDATE admin_users SET email = ?, updated_at = NOW() WHERE id = ?');
            $update->execute([$recoveryEmail, current_admin_id()]);
            audit_log('update_recovery_email', 'admin_user', current_admin_id(), null, ['email' => $recoveryEmail]);
            flash('Recovery email updated.');
            redirect('change_password.php');
        }
    } elseif ($action === 'change_password') {
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (strlen($newPassword) < 12) {
            $error = 'New password must be at least 12 characters.';
        } elseif (!hash_equals($newPassword, $confirmPassword)) {
            $error = 'New passwords do not match.';
        } else {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = db()->prepare('UPDATE admin_users SET password_hash = ?, updated_at = NOW() WHERE id = ?');
            $update->execute([$hash, current_admin_id()]);
            audit_log('change_password', 'admin_user', current_admin_id());
            flash('Password changed.');
            redirect('dashboard.php');
        }
    } else {
        http_response_code(400);
        $error = 'Invalid request.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Account Security</title>
    <link rel="stylesheet" href="<?= e(asset('assets/app.css')) ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= e(site_url('admin/dashboard.php')) ?>">DEVSMW Admin</a>
    <nav><a href="<?= e(site_url('admin/dashboard.php')) ?>">Dashboard</a></nav>
</header>
<main class="page narrow-page">
    <section class="admin-head">
        <div>
            <h1>Account Security</h1>
            <p>Manage your recovery email and password.</p>
        </div>
    </section>

    <?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
    <?php if ($flash = consume_flash()): ?><p class="alert"><?= e($flash['message']) ?></p><?php endif; ?>

    <section class="recent-audit">
        <h2>Recovery Email</h2>
        <p>Set an email address you control. Password reset links will only be sent to this saved address.</p>
        <form method="post" class="edit-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_email">
            <label>Recovery Email
                <input name="recovery_email" type="email" required maxlength="254" value="<?= e($admin['email'] ?? '') ?>" autocomplete="email">
            </label>
            <label>Current Password
                <input name="current_password" type="password" required autocomplete="current-password">
            </label>
            <button type="submit">Save recovery email</button>
        </form>
    </section>

    <section class="recent-audit">
        <h2>Change Password</h2>
        <form method="post" class="edit-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="change_password">
            <label>Current Password <input name="current_password" type="password" required autocomplete="current-password"></label>
            <label>New Password <input name="new_password" type="password" required minlength="12" autocomplete="new-password"></label>
            <label>Confirm New Password <input name="confirm_password" type="password" required minlength="12" autocomplete="new-password"></label>
            <button type="submit">Update password</button>
        </form>
    </section>
</main>
</body>
</html>
