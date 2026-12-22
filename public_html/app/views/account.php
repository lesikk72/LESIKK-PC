<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top('account', 'Личный кабинет', 'История заказов покупателя.', true); ?>
<main class="container page-body" id="content"><div class="section-heading account-heading"><div><h1>Личный кабинет</h1><p><?= e(
    (string) $_SESSION['user_name'],
) ?> · <?= e((string) $_SESSION['user_email']) ?></p></div>
<form method="post" action="logout.php"><input type="hidden" name="csrf" value="<?= e(
    csrf(),
) ?>"><input type="hidden" name="role" value="user"><button class="btn btn-outline">Выйти</button></form></div>
<h2>История заказов</h2>
<?php if ($error): ?><p class="notice" role="alert"><?= e($error) ?></p>
<?php elseif (
    !$history
): ?><p class="empty">Вы пока ничего не заказали. <a class="all-link" href="catalog.php">Открыть каталог</a></p>
<?php else: ?><div class="order-history"><?php foreach ($history as $o): ?>
<article><div><h3>Заказ №<?= (int) $o['id'] ?></h3><span><?= e(
    $statuses[$o['status']] ?? $o['status'],
) ?></span> · <time datetime="<?= e(
    str_replace(' ', 'T', $o['created_at']),
) ?>"><?= e(date('d.m.Y', strtotime($o['created_at']))) ?></time></div>
<ul><?php foreach ($o['items'] as $i): ?><li><?= e(
    $i['product_name'],
) ?>, <?= (int) $i[
    'quantity'
] ?> шт.</li><?php endforeach; ?></ul><strong><?= rub(
    (int) $o['total'],
) ?></strong></article>
<?php endforeach; ?></div><?php endif; ?>
</main><?php site_bottom(); ?>
