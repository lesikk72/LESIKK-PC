<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top(
    'catalog',
    'Каталог товаров',
    'Каталог lesikk pc. Поиск, фильтрация по категории, сортировка по цене.',
); ?>
<main class="container page-body" id="content"><div class="page-title"><h1>Каталог</h1><p>Найдите товар по названию или выберите раздел.</p></div>
<div class="catalog-layout"><aside class="catalog-filters" aria-labelledby="filters-title"><h2 id="filters-title">Фильтры</h2>
<form class="catalog-toolbar" id="catalog-filters" role="search">
<label>Поиск<input id="search" name="q" type="search" placeholder="Например, клавиатура" maxlength="100"></label>
<label>Категория<select id="category" name="category"><option value="">Все категории</option><?php foreach (
    category_names()
    as $name
): ?><option><?= e($name) ?></option><?php endforeach; ?></select></label>
<label>Цена<select id="sort" name="sort"><option value="default">По умолчанию</option><option value="low">Сначала дешевле</option><option value="high">Сначала дороже</option></select></label>
<button type="reset" class="btn btn-outline">Сбросить</button>
</form></aside>
<div class="catalog-results"><p id="notice" class="notice" role="alert" hidden></p><p class="catalog-counter" id="counter" role="status">Загружаем каталог…</p>
<div class="product-grid" id="products"><p class="muted">Загружаем товары…</p></div>
<noscript><p>Включите JavaScript, чтобы фильтровать товары и добавлять их в корзину.</p></noscript></div></div>
</main><?php site_bottom(); ?>
