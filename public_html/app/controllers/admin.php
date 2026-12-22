<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
header('Cache-Control: no-store');
require_admin();
$images = array_map(
    static fn($n) => sprintf('product%02d.webp', $n),
    range(1, 12),
);
$categories = category_names();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try {
        $action = (string) ($_POST['action'] ?? '');
        if ($action === 'save_product') {
            $id = filter_var($_POST['id'] ?? '0', FILTER_VALIDATE_INT);
            $name = trim((string) ($_POST['name'] ?? ''));
            $category = (string) ($_POST['category'] ?? '');
            $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_INT);
            $stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_INT);
            $supplier = trim((string) ($_POST['supplier'] ?? ''));
            $image = (string) ($_POST['image'] ?? 'product01.webp');
            $description = trim((string) ($_POST['description'] ?? ''));
            if (!$id && $id !== 0) {
                throw new DomainException('Неверный ID');
            }
            if (
                $name === '' ||
                text_length($name) > 150 ||
                !in_array($category, $categories, true) ||
                $price === false ||
                $price < 1 ||
                $price > 10000000 ||
                $stock === false ||
                $stock < 0 ||
                $stock > 100000 ||
                !in_array($image, $images, true) ||
                text_length($description) > 500 ||
                text_length($supplier) > 120
            ) {
                throw new DomainException(
                    'Проверьте название, категорию, цену, остаток и описание',
                );
            }
            save_product($id, [
                $name,
                $category,
                $price,
                $stock,
                $supplier,
                $image,
                $description,
            ]);
        } elseif ($action === 'archive') {
            $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                throw new DomainException('Неверный товар');
            }
            archive_product($id);
        } elseif ($action === 'order_status') {
            $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
            $status = (string) ($_POST['status'] ?? '');
            if (
                !$id ||
                !in_array($status, ['new', 'done', 'cancelled'], true)
            ) {
                throw new DomainException('Неверный статус');
            }
            change_order_status($id, $status);
        } else {
            throw new DomainException('Неизвестное действие');
        }
        header('Location: admin.php?success=1');
        exit();
    } catch (Throwable $ex) {
        if (!($ex instanceof DomainException)) {
            error_log($ex->getMessage());
        }
        $error =
            $ex instanceof DomainException
                ? $ex->getMessage()
                : 'Не удалось сохранить изменения.';
    }
}
try {
    $products = get_admin_products();
    $orders = get_admin_orders();
    $stat = get_order_stats();
    $lowStock = get_low_stock();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $products = [];
    $orders = [];
    $stat = ['total_orders' => 0, 'revenue' => 0];
    $lowStock = 0;
    $error = 'Не удалось загрузить данные.';
}
$statusNames = [
    'new' => 'Новый',
    'done' => 'Выполнен',
    'cancelled' => 'Отменён',
];
visitor_page('admin');
require APP_DIR . '/views/admin.php';
