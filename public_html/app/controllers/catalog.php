<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
visitor_page('catalog');
require APP_DIR . '/views/catalog.php';
