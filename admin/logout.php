<?php
require __DIR__ . '/../includes/bootstrap.php';
set_page_cache_control('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

verify_csrf();

if (is_admin()) {
    audit_log('logout', 'admin_user', current_admin_id());
}

session_destroy();
redirect('login.php');
