<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
require_admin();
header('Cache-Control: no-store');
$error = '';
$row = [];
$stats = [];
try {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        check_csrf();
        $fields = [];
        foreach (
            ['title' => 120, 'description' => 220, 'body' => 8000]
            as $k => $max
        ) {
            $v = is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
            if ($v === '' || text_length($v) > $max) {
                throw new DomainException(
                    'Заполните все поля, не превышая указанную длину.',
                );
            }
            $fields[] = $v;
        }
        save_about_page($fields);
        header('Location: admin-content.php?saved=1', true, 303);
        exit();
    }
} catch (Throwable $ex) {
    if ($ex instanceof DomainException) {
        $error = $ex->getMessage();
    } else {
        error_log($ex->getMessage());
        $error = 'Не удалось сохранить страницу.';
    }
}
try {
    $row = get_about_page();
    $stats = get_visit_stats();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $error = 'Данные временно недоступны.';
}
visitor_page('admin-content');
require APP_DIR . '/views/admin-content.php';
