<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top(
    'signin',
    'Вход в кабинет',
    'Личный кабинет покупателя lesikk pc.',
    true,
); ?>
<main class="container page-body" id="content"><section class="auth-card"><div class="auth-intro">
<h1>Вход в кабинет</h1><p>Войдите, чтобы оформить заказ и увидеть историю покупок.</p>
</div><div class="auth-fields"><?php if (
    $error
): ?><p class="notice" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(
    csrf(),
) ?>"><input type="hidden" name="next" value="<?= e($next) ?>">
<label>Электронная почта<input type="email" name="email" value="<?= e(
    $email,
) ?>" required maxlength="120" autocomplete="username"></label>
<label>Пароль<input type="password" name="password" required maxlength="72" autocomplete="current-password"></label>
<button class="btn" type="submit">Войти</button></form>
<p class="auth-next">Ещё нет аккаунта? <a class="all-link" href="register.php?next=<?= e(
    $next,
) ?>">Зарегистрироваться</a></p>
</div></section></main><?php site_bottom(); ?>
