<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top(
    'register',
    'Регистрация',
    'Создание аккаунта покупателя lesikk pc.',
    true,
); ?>
<main class="container page-body" id="content"><section class="auth-card"><div class="auth-intro">
<h1>Регистрация</h1><p>Создайте аккаунт, чтобы сохранять заказы. Для учебного проекта используйте вымышленную почту.</p>
</div><div class="auth-fields"><?php if (
    $error
): ?><p class="notice" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(
    csrf(),
) ?>"><input type="hidden" name="next" value="<?= e($next) ?>">
<label>Имя<input name="name" value="<?= e(
    $name,
) ?>" required minlength="2" maxlength="120" autocomplete="name"></label>
<label>Электронная почта<input type="email" name="email" value="<?= e(
    $email,
) ?>" required maxlength="120" autocomplete="username"></label>
<label>Пароль<span class="small">От 10 до 72 латинских символов и цифр.</span><input type="password" name="password" required minlength="10" maxlength="72" autocomplete="new-password"></label>
<button class="btn" type="submit">Создать аккаунт</button></form>
<p class="auth-next">Уже есть аккаунт? <a class="all-link" href="signin.php?next=<?= e(
    $next,
) ?>">Войти</a></p>
</div></section></main><?php site_bottom(); ?>
