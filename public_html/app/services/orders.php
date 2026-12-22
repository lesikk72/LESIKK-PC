<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Проверяем остатки, считаем стоимость и сохраняем заказ целиком.
function place_order(int $userId, array $contact, array $quantities): array
{
    ksort($quantities); // Блокируем товары в одинаковом порядке.
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $lines = [];
        $total = 0;
        foreach ($quantities as $id => $count) {
            $product = lock_product((int) $id);
            if (!$product || (int) $product['stock'] < $count) {
                throw new DomainException(
                    'Товар закончился или его недостаточно на складе. Обновите корзину.',
                );
            }
            $lines[] = [
                'id' => $id,
                'name' => $product['name'],
                'price' => (int) $product['price'],
                'quantity' => $count,
            ];
            $total += (int) $product['price'] * $count;
        }
        if ($total > 4294967295) {
            throw new DomainException('Сумма заказа слишком большая');
        }
        $orderId = insert_order($userId, $contact, $total);
        foreach ($lines as $line) {
            insert_order_line($orderId, $line);
            change_stock((int) $line['id'], -(int) $line['quantity']);
        }
        $pdo->commit();
        return ['order_id' => $orderId, 'total' => $total];
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}
// При отмене заказа возвращаем остатки на склад только один раз.
function change_order_status(int $id, string $status): void
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $old = lock_order_status($id);
        if ($old === false) {
            throw new DomainException('Заказ не найден');
        }
        if ($old === 'cancelled' && $status !== 'cancelled') {
            throw new DomainException(
                'Отменённый заказ нельзя восстановить автоматически',
            );
        }
        if ($old !== 'cancelled' && $status === 'cancelled') {
            foreach (get_order_lines($id) as $item) {
                if ($item['product_id'] !== null) {
                    change_stock(
                        (int) $item['product_id'],
                        (int) $item['quantity'],
                    );
                }
            }
        }
        update_order_status($id, $status);
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}
