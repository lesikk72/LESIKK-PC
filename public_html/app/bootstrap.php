<?php
if (!defined('LESIKK_ENTRY')) {
    http_response_code(404);
    exit;
}
// Общая точка подключения слоев сайта.
define('APP_DIR', __DIR__);
define('PUBLIC_DIR', dirname(__DIR__));
require APP_DIR . '/config/database.php';
require APP_DIR . '/config/setup.php';
require APP_DIR . '/models/database.php';
require APP_DIR . '/services/session.php';
require APP_DIR . '/services/helpers.php';
require APP_DIR . '/models/products.php';
require APP_DIR . '/models/users.php';
require APP_DIR . '/models/orders.php';
require APP_DIR . '/models/pages.php';
require APP_DIR . '/services/orders.php';
require APP_DIR . '/services/visits.php';
require APP_DIR . '/views/layout.php';
