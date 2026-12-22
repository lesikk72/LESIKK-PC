<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Контроллер запросов AJAX: выбираем нужное действие.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function json_reply(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}
function bad_input(string $error, int $code = 400): never
{
    json_reply(['ok' => false, 'error' => $error], $code);
}
$action = $_GET['action'] ?? 'products';
try {
    if ($action === 'products' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $category = is_string($_GET['category'] ?? null)
            ? trim($_GET['category'])
            : '';
        $sort = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : 'default';
        if (text_length($q) > 100 || text_length($category) > 50) {
            bad_input('Уточните параметры поиска');
        }
        $products = get_products($q, $category, $sort);
        json_reply(['ok' => true, 'products' => $products]);
    }
    if ($action !== 'order' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
        bad_input('Страница не найдена', 404);
    }
    if (empty($_SESSION['user_id'])) {
        bad_input('Войдите в личный кабинет, чтобы оформить заказ', 401);
    }
    if (
        !is_string($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null) ||
        !hash_equals(csrf(), $_SERVER['HTTP_X_CSRF_TOKEN'])
    ) {
        bad_input('Обновите страницу и повторите заказ', 403);
    }
    if (
        strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0])) !==
        'application/json'
    ) {
        bad_input('Неверный формат данных', 415);
    }
    if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 65536) {
        bad_input('Слишком большой запрос', 413);
    }

    // В браузере хранится корзина, а настоящая цена всегда берётся из базы данных.
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        bad_input('Неверный формат данных');
    }
    foreach (['name', 'phone', 'email', 'address'] as $field) {
        if (isset($input[$field]) && !is_string($input[$field])) {
            bad_input('Проверьте данные заказа');
        }
    }
    $name = trim((string) ($input['name'] ?? ''));
    $phone = trim((string) ($input['phone'] ?? ''));
    $email = trim((string) ($input['email'] ?? ''));
    $address = trim((string) ($input['address'] ?? ''));
    $items = $input['items'] ?? [];
    if (
        text_length($name) < 2 ||
        text_length($name) > 120 ||
        !preg_match('/^[+0-9()\s-]{7,30}$/u', $phone) ||
        text_length($address) < 5 ||
        text_length($address) > 255
    ) {
        bad_input('Проверьте имя, телефон и адрес');
    }
    if (
        text_length($email) > 120 ||
        ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))
    ) {
        bad_input('Проверьте email');
    }
    if (!is_array($items) || count($items) < 1 || count($items) > 30) {
        bad_input('Корзина пуста или слишком велика');
    }

    $quantities = [];
    foreach ($items as $item) {
        if (!is_array($item)) {
            bad_input('Неверный товар');
        }
        $id = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
        $count = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
        if (
            $id === false ||
            $id === null ||
            $id < 1 ||
            $count === false ||
            $count === null ||
            $count < 1 ||
            $count > 20
        ) {
            bad_input('Недопустимое количество');
        }
        $quantities[$id] = ($quantities[$id] ?? 0) + $count;
        if ($quantities[$id] > 20) {
            bad_input('Не более 20 единиц одного товара');
        }
    }
    try {
        $result = place_order(
            (int) $_SESSION['user_id'],
            compact('name', 'phone', 'email', 'address'),
            $quantities,
        );
        json_reply(['ok' => true] + $result);
    } catch (DomainException $error) {
        bad_input($error->getMessage(), 409);
    }
} catch (Throwable $error) {
    // Подробности ошибки записываются в журнал сервера, а не показываются клиенту.
    error_log('lesikk pc: ' . $error->getMessage());
    bad_input('Сервис временно недоступен. Попробуйте позже.', 500);
}
