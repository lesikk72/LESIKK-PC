<?php
// Главная страница: быстрый поиск, разделы и основные товары.
site_top(
    'home',
    'Компьютеры и периферия',
    'Компьютеры, ноутбуки, мониторы, комплектующие и периферия. Цены и наличие в каталоге lesikk pc.',
); ?>
<main id="content">
    <section class="container front" aria-labelledby="front-title">
        <form class="front-search" action="catalog.php" method="get" role="search">
            <label for="front-search">Поиск по магазину</label>
            <div class="front-search-row">
                <input id="front-search" name="q" type="search" placeholder="Например, монитор или видеокарта" maxlength="100">
                <button class="btn" type="submit">Найти</button>
            </div>
        </form>
        <div class="front-layout">
            <nav class="front-categories" aria-label="Категории товаров">
                <strong>Каталог</strong>
                <?php foreach (category_names() as $name): ?>
                    <a href="catalog.php?category=<?= urlencode(
                        $name,
                    ) ?>"><?= e($name) ?></a>
                <?php endforeach; ?>
                <a class="category-all" href="catalog.php">Все товары</a>
            </nav>
            <div class="shop-hero">
                <img class="shop-hero-image" src="assets/img/hero.webp" alt="" width="1672" height="941" fetchpriority="high">
                <div class="front-copy">
                    <h1 id="front-title">Компьютеры<br>и периферия</h1>
                    <p>Готовые ПК, мониторы и техника для игр, работы и учёбы.</p>
                    <a class="btn" href="catalog.php">Открыть каталог</a>
                </div>
            </div>
        </div>
    </section>
    <section class="section products-section container featured" aria-labelledby="featured">
        <div class="section-heading">
            <h2 id="featured">Товары в каталоге</h2>
            <a href="catalog.php" class="all-link">Все товары</a>
        </div>
        <p id="notice" class="notice" role="alert" hidden></p>
        <div class="product-grid" id="products"><p class="muted">Загружаем товары…</p></div>
        <noscript><p>Включите JavaScript для показа остатков и корзины.</p></noscript>
    </section>
</main>
<?php site_bottom(); ?>
