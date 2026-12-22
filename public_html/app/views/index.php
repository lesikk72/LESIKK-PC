<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top(
    'home',
    'Компьютеры и периферия',
    'Компьютеры, ноутбуки, мониторы, комплектующие и периферия. Цены и наличие в каталоге lesikk pc.',
);
// Изображения для разделов каталога.
$categoryImages = [
    'Компьютеры' => 'product01.webp',
    'Ноутбуки' => 'product09.webp',
    'Мониторы' => 'product03.webp',
    'Периферия' => 'product04.webp',
    'Комплектующие' => 'product08.webp',
    'Аксессуары' => 'product12.webp',
];
?>
<main id="content">
    <section class="container front" aria-labelledby="front-title">
        <form class="front-search" action="catalog.php" method="get" role="search">
            <label for="front-search">Найти в каталоге</label>
            <div class="front-search-row">
                <input id="front-search" name="q" type="search" placeholder="Монитор, ноутбук, видеокарта…" maxlength="100">
                <button class="btn" type="submit">Найти</button>
            </div>
        </form>
        <div class="shop-hero">
            <img class="shop-hero-image" src="assets/img/hero.webp" alt="" width="1672" height="941" fetchpriority="high">
            <div class="front-copy">
                <h1 id="front-title">Компьютеры<br> <span>и периферия</span></h1>
                <p>Собери своё рабочее место. Выбирай готовые ПК, ноутбуки, мониторы и комплектующие для работы и игр.</p>
                <div class="hero-actions">
                    <a class="btn" href="catalog.php">Открыть каталог</a>
                    <a class="btn btn-outline" href="catalog.php?category=<?= urlencode('Компьютеры') ?>">Готовые ПК</a>
                </div>
            </div>
        </div>
    </section>
    <section class="container category-section" aria-labelledby="category-title">
        <div class="section-heading">
            <h2 id="category-title">Выбрать категорию</h2>
            <a href="catalog.php" class="all-link">Весь каталог</a>
        </div>
        <nav class="front-categories" aria-label="Категории товаров">
            <?php foreach (category_names() as $name): ?>
                <a href="catalog.php?category=<?= urlencode($name) ?>">
                    <?php if (isset($categoryImages[$name])): ?>
                        <span class="category-image"><img src="assets/img/<?= e($categoryImages[$name]) ?>" alt="" width="100" height="80"></span>
                    <?php endif; ?>
                    <span><?= e($name) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </section>
    <section class="section products-section container featured" aria-labelledby="featured">
        <div class="section-heading featured-heading">
            <div>
                <h2 id="featured">Товары в каталоге</h2>
                <p>Цены, характеристики и наличие на складе</p>
            </div>
            <a href="catalog.php" class="all-link">Все товары</a>
        </div>
        <p id="notice" class="notice" role="alert" hidden></p>
        <div class="product-grid" id="products"><p class="muted">Загружаем товары…</p></div>
        <noscript><p>Включите JavaScript для показа остатков и корзины.</p></noscript>
    </section>
</main>
<?php site_bottom(); ?>
