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
$email = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    check_csrf();
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    try {
        $now = time();
        $attempts = array_filter(
            $_SESSION['login_attempts'] ?? [],
            static fn($t) => $t > $now - 60,
        );
        if (count($attempts) >= 8) {
            $error = 'Слишком много попыток. Попробуйте через минуту.';
        } else {
            $attempts[] = $now;
            $_SESSION['login_attempts'] = $attempts;
            $u = find_user($email);
            if (
                $u &&
                strlen($password) <= 72 &&
                password_verify($password, $u['password_hash'])
            ) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $u['id'];
                $_SESSION['user_name'] = $u['name'];
                $_SESSION['user_email'] = $u['email'];
                unset($_SESSION['login_attempts'], $_SESSION['csrf']);
                header('Location: ' . $target, true, 303);
                exit();
            }
            $error = 'Неверная почта или пароль.';
        }
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        $error = 'Не удалось войти. Попробуйте позже.';
    }
}
visitor_page('signin');
require APP_DIR . '/views/signin.php';
