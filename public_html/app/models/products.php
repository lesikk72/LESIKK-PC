<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Запрашиваем товары с учетом поиска, категории и сортировки.
function get_products(
    string $q = '',
    string $category = '',
    string $sort = 'default',
): array {
    $order =
        $sort === 'low'
            ? 'price ASC,id'
            : ($sort === 'high'
                ? 'price DESC,id'
                : 'id');
    $sql =
        'SELECT id,name,category,price,stock,supplier,image,description FROM products WHERE active=1';
    $args = [];
    if ($q !== '') {
        $sql .= ' AND (LOCATE(?,name)>0 OR LOCATE(?,description)>0)';
        $args[] = $q;
        $args[] = $q;
    }
    if ($category !== '') {
        $sql .= ' AND category=?';
        $args[] = $category;
    }
    $query = db()->prepare($sql . ' ORDER BY ' . $order);
    $query->execute($args);
    return $query->fetchAll();
}
function get_admin_products(): array
{
    return db()
        ->query('SELECT * FROM products WHERE active=1 ORDER BY id DESC')
        ->fetchAll();
}
function get_low_stock(): int
{
    return (int) db()
        ->query('SELECT COUNT(*) FROM products WHERE active=1 AND stock<=5')
        ->fetchColumn();
}
function save_product(int $id, array $fields): void
{
    if ($id > 0) {
        $query = db()->prepare(
            'UPDATE products SET name=?,category=?,price=?,stock=?,supplier=?,image=?,description=? WHERE id=?',
        );
        $fields[] = $id;
    } else {
        $query = db()->prepare(
            'INSERT INTO products(name,category,price,stock,supplier,image,description) VALUES(?,?,?,?,?,?,?)',
        );
    }
    $query->execute($fields);
}
function archive_product(int $id): void
{
    db()
        ->prepare('UPDATE products SET active=0 WHERE id=?')
        ->execute([$id]);
}
function lock_product(int $id)
{
    $query = db()->prepare(
        'SELECT id,name,price,stock FROM products WHERE id=? AND active=1 FOR UPDATE',
    );
    $query->execute([$id]);
    return $query->fetch();
}
function change_stock(int $id, int $delta): void
{
    db()
        ->prepare('UPDATE products SET stock=stock+? WHERE id=?')
        ->execute([$delta, $id]);
}
