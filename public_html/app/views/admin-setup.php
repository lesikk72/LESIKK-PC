<?php site_top('admin-setup', 'Создать администратора', 'Настройка доступа к управлению сайтом.', true); ?>
<main class="container page-body" id="content">
    <section class="auth-card">
        <div class="auth-intro">
            <h1>Создать администратора</h1>
            <p>Учётную запись можно создать только один раз.</p>
        </div>
        <div class="auth-fields">
            <?php if ($error): ?><p class="notice" role="alert"><?= e($error) ?></p><?php endif; ?>
            <?php if ($enabled): ?>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <label>Электронная почта<input type="email" name="email" required maxlength="120" autocomplete="username"></label>
                <label>Пароль<input type="password" name="password" required minlength="10" maxlength="72" autocomplete="new-password"></label>
                <label>Повторите пароль<input type="password" name="confirm" required minlength="10" maxlength="72" autocomplete="new-password"></label>
                <label>Код настройки<input type="password" name="setup_key" required autocomplete="off"></label>
                <button class="btn" type="submit">Создать администратора</button>
            </form>
            <?php else: ?>
            <p>Регистрация пока закрыта. Включить её можно через код настройки и HTTPS.</p>
            <?php endif; ?>
            <p class="auth-next"><a class="all-link" href="login.php">Вернуться ко входу</a></p>
        </div>
    </section>
</main>
<?php site_bottom(); ?>
