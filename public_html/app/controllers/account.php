<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
if (empty($_SESSION['user_id'])) {
    header('Location: signin.php');
    exit();
}
header('Cache-Control: no-store');
$history = [];
$error = '';
$statuses = ['new' => 'Новый', 'done' => 'Выполнен', 'cancelled' => 'Отменён'];
try {
    $history = get_user_orders((int) $_SESSION['user_id']);
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $error = 'История заказов временно недоступна.';
}
visitor_page('account');
require APP_DIR . '/views/account.php';
