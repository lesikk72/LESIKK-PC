<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Учитываем посещение один раз в день на сессию.
function visitor_page(string $page): void
{
    if (
        !in_array($page, ['home', 'catalog', 'cart', 'about'], true) ||
        ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET'
    ) {
        return;
    }
    try {
        $day = date('Y-m-d');
        add_view($day, $page);
        if (($_SESSION['visit_day'] ?? '') !== $day) {
            add_view($day, 'visit');
            $_SESSION['visit_day'] = $day;
        }
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
    }
}
