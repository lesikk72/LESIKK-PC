<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Выход доступен только из личного кабинета.');
}
check_csrf();
if (($_POST['role'] ?? '') === 'admin') {
    unset($_SESSION['admin_id'], $_SESSION['admin_email']);
} else {
    unset(
        $_SESSION['user_id'],
        $_SESSION['user_name'],
        $_SESSION['user_email'],
    );
}
unset($_SESSION['csrf']);
session_regenerate_id(true);
header('Location: index.php', true, 303);
