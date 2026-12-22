<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
header('Cache-Control: no-store');
if (!empty($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit();
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    try {
        $admin = find_admin($email);
        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            header('Location: admin.php');
            exit();
        }
        $error = 'Неверный email или пароль.';
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        $error = 'Вход временно недоступен.';
    }
}
$showSetup = false;
try {
    $showSetup = !has_admin();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
}
visitor_page('login');
require APP_DIR . '/views/login.php';
