<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Получаем заказы и позиции заказа из базы.
function get_user_orders(int $userId): array
{
    $query = db()->prepare(
        'SELECT id,total,status,created_at FROM orders WHERE user_id=? ORDER BY id DESC LIMIT 50',
    );
    $query->execute([$userId]);
    $orders = $query->fetchAll();
    $line = db()->prepare(
        'SELECT product_name,quantity FROM order_items WHERE order_id=? ORDER BY id',
    );
    foreach ($orders as &$order) {
        $line->execute([(int) $order['id']]);
        $order['items'] = $line->fetchAll();
    }
    unset($order);
    return $orders;
}
function get_admin_orders(): array
{
    return db()
        ->query(
            'SELECT * FROM orders ORDER BY created_at DESC, id DESC LIMIT 100',
        )
        ->fetchAll();
}
function get_order_stats(): array
{
    return db()
        ->query(
            "SELECT COUNT(*) AS total_orders, COALESCE(SUM(CASE WHEN status != 'cancelled' THEN total ELSE 0 END),0) AS revenue FROM orders",
        )
        ->fetch();
}
function insert_order(int $userId, array $contact, int $total): int
{
    $query = db()->prepare(
        "INSERT INTO orders(user_id,customer_name,phone,email,address,total,status) VALUES(?,?,?,?,?,?,'new')",
    );
    $query->execute([
        $userId,
        $contact['name'],
        $contact['phone'],
        $contact['email'],
        $contact['address'],
        $total,
    ]);
    return (int) db()->lastInsertId();
}
function insert_order_line(int $orderId, array $line): void
{
    db()
        ->prepare(
            'INSERT INTO order_items(order_id,product_id,product_name,price,quantity) VALUES(?,?,?,?,?)',
        )
        ->execute([
            $orderId,
            $line['id'],
            $line['name'],
            $line['price'],
            $line['quantity'],
        ]);
}
function lock_order_status(int $id)
{
    $query = db()->prepare('SELECT status FROM orders WHERE id=? FOR UPDATE');
    $query->execute([$id]);
    return $query->fetchColumn();
}
function get_order_lines(int $id): array
{
    $query = db()->prepare(
        'SELECT product_id,quantity FROM order_items WHERE order_id=? ORDER BY product_id',
    );
    $query->execute([$id]);
    return $query->fetchAll();
}
function update_order_status(int $id, string $status): void
{
    db()
        ->prepare('UPDATE orders SET status=? WHERE id=?')
        ->execute([$status, $id]);
}
