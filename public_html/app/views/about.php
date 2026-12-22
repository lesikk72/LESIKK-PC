<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top('about', $row['title'], $row['description']); ?>
<main id="content" class="container page-body"><div class="about-layout"><div>
<h1><?= e($row['title']) ?></h1>
<?php foreach (
    preg_split('/\R\s*\R/u', $row['body'])
    as $paragraph
): ?><p><?= e($paragraph) ?></p><?php endforeach; ?>
<a class="btn" href="catalog.php">Посмотреть каталог</a>
<section class="about-contact"><h2>Информация и контакты</h2><p>Это учебный сайт. Продажи, доставка и обращения покупателей не обслуживаются.</p></section>
</div><figure class="about-products" aria-label="Клавиатура, мышь и гарнитура из каталога"><img src="assets/img/product04.webp" alt="Механическая клавиатура" decoding="async"><img src="assets/img/product05.webp" alt="Игровая мышь" decoding="async"><img src="assets/img/product06.webp" alt="Гарнитура" decoding="async"></figure></div></main><?php site_bottom(); ?>
