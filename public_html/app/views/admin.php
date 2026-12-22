<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top(
    'admin',
    'Панель администратора',
    'Управление товарами и заказами.',
    true,
); ?>
<main class="container admin-page page-body" id="content"><div class="page-title"><h1>Управление магазином</h1><p>Вы вошли как <?= e(
    (string) ($_SESSION['admin_email'] ?? 'администратор'),
) ?></p></div>
<div class="admin-actions"><a class="btn btn-outline" href="admin-content.php">Страницы и статистика</a><a class="all-link" href="#orders">К заказам</a><form method="post" action="logout.php"><input type="hidden" name="csrf" value="<?= e(
    csrf(),
) ?>"><input type="hidden" name="role" value="admin"><button class="btn btn-outline">Завершить сеанс</button></form></div>
<?php
if (
    isset($_GET['success'])
): ?><p class="alert success">Изменения сохранены.</p><?php endif;
if ($error): ?><p class="alert error"><?= e($error) ?></p><?php endif;
?>
<div class="stats"><article><span>Товаров в каталоге</span><strong><?= count(
    $products,
) ?></strong></article><article><span>Всего заказов</span><strong><?= (int) $stat[
    'total_orders'
] ?></strong></article><article><span>Сумма заказов (без отменённых)</span><strong><?= rub(
    (int) $stat['revenue'],
) ?></strong></article><article><span>Остаток ≤ 5 шт.</span><strong><?= $lowStock ?></strong></article></div>
<section class="admin-section" id="products"><div class="section-heading"><h2>Товары</h2><p>Добавление, изменение цены и учёт остатков</p></div>
<details class="form-panel" open><summary><strong>Добавить товар</strong></summary><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= e(
    csrf(),
) ?>"><input type="hidden" name="action" value="save_product"><input type="hidden" name="id" value="0"><label>Название<input name="name" required maxlength="150"></label><label>Категория<select name="category"><?php foreach (
    $categories
    as $c
): ?><option><?= e(
    $c,
) ?></option><?php endforeach; ?></select></label><label>Цена, ₽<input name="price" type="number" min="1" required></label><label>Остаток, шт.<input name="stock" type="number" min="0" required></label><label>Поставщик<input name="supplier" maxlength="120"></label><label>Фото товара<select name="image"><?php foreach (
    $images
    as $img
): ?><option><?= e(
    $img,
) ?></option><?php endforeach; ?></select></label><label class="wide">Описание<textarea name="description" maxlength="500"></textarea></label><button class="btn" type="submit">Добавить</button></form></details>
<div class="admin-list"><?php foreach (
    $products
    as $p
): ?><details class="product-edit"><summary><span class="edit-name"><?= e(
    $p['name'],
) ?></span><span class="muted">Остаток: <?= (int) $p['stock'] ?> · <?= rub(
     (int) $p['price'],
 ) ?></span></summary><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= e(
    csrf(),
) ?>"><input type="hidden" name="action" value="save_product"><input type="hidden" name="id" value="<?= (int) $p[
    'id'
] ?>"><label>Название<input name="name" required maxlength="150" value="<?= e(
    $p['name'],
) ?>"></label><label>Категория<select name="category"><?php foreach (
    $categories
    as $c
): ?><option value="<?= e($c) ?>" <?= $c === $p['category']
    ? 'selected'
    : '' ?>><?= e(
    $c,
) ?></option><?php endforeach; ?></select></label><label>Цена, ₽<input name="price" type="number" min="1" required value="<?= (int) $p[
    'price'
] ?>"></label><label>Остаток, шт.<input name="stock" type="number" min="0" required value="<?= (int) $p[
    'stock'
] ?>"></label><label>Поставщик<input name="supplier" maxlength="120" value="<?= e(
    $p['supplier'],
) ?>"></label><label>Фото товара<select name="image"><?php foreach (
    $images
    as $img
): ?><option <?= $img === $p['image'] ? 'selected' : '' ?>><?= e(
    $img,
) ?></option><?php endforeach; ?></select></label><label class="wide">Описание<textarea name="description" maxlength="500"><?= e(
    $p['description'],
) ?></textarea></label><button type="submit" class="btn">Сохранить</button></form><form method="post" onsubmit="return confirm('Скрыть товар из каталога?')"><input type="hidden" name="csrf" value="<?= e(
    csrf(),
) ?>"><input type="hidden" name="action" value="archive"><input type="hidden" name="id" value="<?= (int) $p[
    'id'
] ?>"><button type="submit" class="text-danger">Скрыть товар из каталога</button></form></details><?php endforeach; ?></div>
</section><section class="admin-section" id="orders"><div class="section-heading"><h2>Заказы</h2><p>Последние 100 заказов. При отмене заказа товары возвращаются на склад.</p></div>
<?php if (!$orders): ?><p class="empty">Заказов пока нет.</p><?php endif; ?>
<div class="admin-list"><?php foreach (
    $orders
    as $o
): ?><article class="order-row"><div><strong>Заказ №<?= (int) $o[
    'id'
] ?> · <?= rub((int) $o['total']) ?></strong><p><?= e(
    $o['customer_name'],
) ?> · <?= e($o['phone']) ?></p><p class="muted"><?= e(
    $o['address'],
) ?> · <?= e(
     $o['created_at'],
 ) ?></p></div><form method="post" class="order-status"><input type="hidden" name="csrf" value="<?= e(
    csrf(),
) ?>"><input type="hidden" name="action" value="order_status"><input type="hidden" name="id" value="<?= (int) $o[
    'id'
] ?>"><select name="status" <?= $o['status'] === 'cancelled'
    ? 'disabled'
    : '' ?>><?php foreach (
    $statusNames
    as $key => $label
): ?><option value="<?= e($key) ?>" <?= $o['status'] === $key
    ? 'selected'
    : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><?php if (
    $o['status'] !== 'cancelled'
): ?><button class="btn btn-small">Сохранить</button><?php endif; ?></form></article><?php endforeach; ?></div></section>
</main><?php site_bottom(); ?>
