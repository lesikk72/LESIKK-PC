<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Подключение к MySQL.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'lesikkpc_db');
define('DB_USER', getenv('DB_USER') ?: 'lesikkpc_user');
define(
    'DB_PASS',
    getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'CHANGE_ME',
);
