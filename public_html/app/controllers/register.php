<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
$next =
    ($_GET['next'] ?? ($_POST['next'] ?? '')) === 'cart' ? 'cart' : 'account';
$target = $next === 'cart' ? 'cart.php' : 'account.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . $target);
    exit();
}
$error = '';
$name = '';
$email = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    check_csrf();
    $name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (
        text_length($name) < 2 ||
        text_length($name) > 120 ||
        strlen($email) > 120 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 10 ||
        strlen($password) > 72
    ) {
        $error =
            'Проверьте имя и почту. Для пароля используйте от 10 до 72 латинских символов и цифр.';
    } else {
        try {
            $id = add_user(
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
            );
            session_regenerate_id(true);
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            unset($_SESSION['csrf']);
            header('Location: ' . $target, true, 303);
            exit();
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $error = 'Аккаунт с этой почтой уже есть. Войдите в кабинет.';
            } else {
                error_log($ex->getMessage());
                $error = 'Не удалось создать аккаунт. Попробуйте позже.';
            }
        }
    }
}
visitor_page('register');
require APP_DIR . '/views/register.php';
