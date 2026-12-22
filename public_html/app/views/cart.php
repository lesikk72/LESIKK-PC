<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top('cart', 'Корзина', 'Корзина и оформление учебного заказа.', true); ?>
<main class="container page-body" id="content"><div class="page-title"><h1>Корзина</h1><p>Проверьте товары и количество перед оформлением.</p></div><p id="notice" class="notice" role="alert" hidden></p>
<div class="cart-layout"><div><div id="cart-list" class="cart-list"><p class="muted">Загружаем корзину…</p></div><a href="catalog.php" class="all-link continue">Вернуться в каталог</a></div>
<aside class="checkout"><h2 class="checkout-title">Ваш заказ</h2><div class="checkout-total d-flex justify-content-between"><span>Итого</span><strong id="total">0 ₽</strong></div>
<?php if (
    empty($_SESSION['user_id'])
): ?><p>Войдите, чтобы оформить заказ и увидеть его в истории.</p><a class="btn btn-wide" href="signin.php?next=cart">Войти в кабинет</a><?php else: ?>
<form id="order-form"><label>Имя<input name="name" value="<?= e(
    (string) ($_SESSION['user_name'] ?? ''),
) ?>" maxlength="120" minlength="2" required autocomplete="name"></label><label>Телефон<input type="tel" name="phone" placeholder="+7 900 000-00-00" maxlength="30" required autocomplete="tel"></label><label>Почта<input type="email" name="email" value="<?= e(
    (string) ($_SESSION['user_email'] ?? ''),
) ?>" maxlength="120" autocomplete="email"></label><label>Адрес<input name="address" placeholder="Город, улица, дом" maxlength="255" minlength="5" required autocomplete="street-address"></label><button class="btn btn-wide" type="submit" id="order-button" disabled>Оформить заказ</button></form>
<?php endif; ?><p class="small">Для проверки указывайте вымышленные контакты. Оплата и доставка не выполняются.</p><div class="success-box" id="order-success" role="status" hidden></div></aside></div>
</main><?php site_bottom(); ?>
