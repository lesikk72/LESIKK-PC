<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}

$email = $argv[1] ?? '';
$password = rtrim((string) fgets(STDIN), "\r\n");
if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 120 ||
    strlen($password) < 10 ||
    strlen($password) > 72
) {
    fwrite(
        STDERR,
        "Укажите почту аргументом и передайте пароль (10–72 байта) через stdin.\n",
    );
    exit(1);
}
try {
    create_first_admin($email, password_hash($password, PASSWORD_DEFAULT));
    echo "Аккаунт администратора создан.\n";
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    exit(1);
}
