<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
header('Cache-Control: no-store');

$error = '';
$enabled = false;
$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
$key = ADMIN_SETUP_KEY;

try {
    if (has_admin()) {
        header('Location: login.php', true, 303);
        exit;
    }
    $enabled = strlen($key) >= 20 && $https;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        if (!$enabled) {
            http_response_code(403);
            $error = 'Создание администратора пока закрыто.';
        } else {
            $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $confirm = is_string($_POST['confirm'] ?? null) ? $_POST['confirm'] : '';
            $code = is_string($_POST['setup_key'] ?? null) ? $_POST['setup_key'] : '';

            if (!hash_equals($key, $code)) {
                $error = 'Неверный код настройки.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
                $error = 'Проверьте электронную почту.';
            } elseif (strlen($password) < 10 || strlen($password) > 72 || $password !== $confirm) {
                $error = 'Пароли должны совпадать, длина от 10 до 72 байт.';
            } else {
                create_first_admin($email, password_hash($password, PASSWORD_DEFAULT));
                $admin = find_admin($email);
                session_regenerate_id(true);
                unset($_SESSION['csrf']);
                $_SESSION['admin_id'] = (int) $admin['id'];
                $_SESSION['admin_email'] = $admin['email'];
                header('Location: admin.php', true, 303);
                exit;
            }
        }
    }
} catch (DomainException $ex) {
    $error = $ex->getMessage();
    $enabled = false;
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $error = 'Не удалось создать администратора. Проверьте подключение к базе.';
    $enabled = false;
}
require APP_DIR . '/views/admin-setup.php';
