<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top(
    'admin-login',
    'Вход администратора',
    'Управление товарами, заказами и страницами lesikk pc.',
    true,
); ?>
<main class="container page-body" id="content"><section class="auth-card"><div class="auth-intro">
<h1>Вход администратора</h1><p>Управление каталогом, заказами и страницами.</p>
</div><div class="auth-fields"><?php if (
    $error
): ?><p class="notice" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(
    csrf(),
) ?>"><label>Электронная почта<input type="email" name="email" required maxlength="120" autocomplete="username"></label><label>Пароль<input type="password" name="password" required maxlength="72" autocomplete="current-password"></label><button class="btn">Войти</button></form>
<?php if ($showSetup): ?><p class="auth-next"><a class="all-link" href="admin-setup.php">Создать администратора</a></p><?php endif; ?>
<p class="auth-next"><a class="all-link" href="signin.php">Вход для покупателей</a></p>
</div></section></main><?php site_bottom(); ?>
