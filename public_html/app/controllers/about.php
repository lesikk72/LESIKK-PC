<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
$row = [
    'title' => 'О магазине',
    'description' => 'Информация о lesikk pc.',
    'body' => 'lesikk pc — учебный магазин компьютеров и периферии.',
];
try {
    $result = get_about_page();
    if ($result) {
        $row = $result;
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
}
visitor_page('about');
require APP_DIR . '/views/about.php';
