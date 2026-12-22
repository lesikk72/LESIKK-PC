<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Создаём одно подключение к базе для всего запроса.
function db(): PDO
{
    static $connection = null;
    if ($connection === null) {
        $connection = new PDO(
            'mysql:' .
                (getenv('DB_SOCKET')
                    ? 'unix_socket=' . getenv('DB_SOCKET')
                    : 'host=' .
                        DB_HOST .
                        ';port=' .
                        (int) (getenv('DB_PORT') ?: 3306)) .
                ';dbname=' .
                DB_NAME .
                ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ],
        );
    }
    return $connection;
}
