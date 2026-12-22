<?php
// Общая точка подключения слоев сайта.
define('APP_DIR', __DIR__);
define('PUBLIC_DIR', dirname(__DIR__) . '/public_html');
require APP_DIR . '/config/database.php';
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
