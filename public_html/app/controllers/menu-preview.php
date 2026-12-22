<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
visitor_page('xml');
require APP_DIR . '/views/menu-preview.php';
