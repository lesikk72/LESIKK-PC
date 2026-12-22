<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Настройки сессии, защита форм и проверка доступа.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_name('LESIKKPCSESSID');
    session_start();
}

function csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}
function check_csrf(): void
{
    if (
        !is_string($_POST['csrf'] ?? null) ||
        !hash_equals(csrf(), $_POST['csrf'])
    ) {
        http_response_code(403);
        exit('Неверный токен формы. Обновите страницу.');
    }
}
function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit();
    }
}
