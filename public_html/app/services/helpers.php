<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Вспомогательные функции для текста, цены и разделов каталога.
function text_length(string $value): int
{
    $count = preg_match_all('/./us', $value);
    return $count === false ? strlen($value) : $count;
}
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function rub(int $n): string
{
    return number_format($n, 0, '', ' ') . ' ₽';
}
function category_names(): array
{
    return [
        'Компьютеры',
        'Ноутбуки',
        'Мониторы',
        'Периферия',
        'Комплектующие',
        'Аксессуары',
    ];
}
