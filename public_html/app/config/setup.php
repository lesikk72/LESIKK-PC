<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Одноразовый ключ для создания первого администратора.
define('ADMIN_SETUP_KEY', getenv('ADMIN_SETUP_KEY') ?: '');
