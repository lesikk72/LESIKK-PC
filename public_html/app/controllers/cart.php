<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
visitor_page('cart');
require APP_DIR . '/views/cart.php';
