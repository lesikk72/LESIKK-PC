<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top(
    'admin-content',
    'Страницы и статистика',
    'Управление содержанием и сводка посещений.',
    true,
); ?>
<main class="container page-body admin-page" id="content"><div class="section-heading"><h1>Страницы и статистика</h1><a class="btn btn-outline" href="admin.php">Товары и заказы</a></div>
<?php if (
    isset($_GET['saved'])
): ?><p class="success-box" role="status">Изменения сохранены.</p><?php endif; ?>
<?php if ($error): ?><p class="notice" role="alert"><?= e(
    $error,
) ?></p><?php endif; ?>
<section class="admin-section"><h2>Редактор страницы «О магазине»</h2>
<form method="post" class="cms-form"><input type="hidden" name="csrf" value="<?= e(
    csrf(),
) ?>">
<label>Заголовок<input name="title" value="<?= e(
    $row['title'] ?? '',
) ?>" maxlength="120" required></label>
<label>Описание для поиска<input name="description" value="<?= e(
    $row['description'] ?? '',
) ?>" maxlength="220" required></label>
<label>Текст страницы<textarea name="body" rows="7" maxlength="8000" required><?= e(
    $row['body'] ?? '',
) ?></textarea></label>
<button class="btn">Сохранить страницу</button> <a class="all-link" href="about.php">Посмотреть страницу</a>
</form>
</section>
<section class="admin-section" id="statistics"><h2>Статистика посещений</h2><p>Одна сессия за день считается одним посещением. Счётчик хранит только агрегированные суммы по дням, без адресов и контактов.</p>
<table class="table table-dark table-striped"><thead><tr><th scope="col">Дата</th><th scope="col">Посещения</th><th scope="col">Просмотры</th></tr></thead><tbody>
<?php foreach ($stats as $s): ?><tr><td><?= e(
    date('d.m.Y', strtotime($s['day'])),
) ?></td><td><?= (int) $s['visits'] ?></td><td><?= (int) $s[
    'views'
] ?></td></tr><?php endforeach; ?>
<?php if (
    !$stats
): ?><tr><td colspan="3">Нет зарегистрированных просмотров.</td></tr><?php endif; ?>
</tbody></table></section>
</main><?php site_bottom(); ?>
