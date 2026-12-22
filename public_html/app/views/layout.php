<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Общая шапка, меню и подвал всех страниц.
function navigation(string $current): string
{
    if (class_exists('DOMDocument') && class_exists('XSLTProcessor')) {
        $xml = new DOMDocument();
        $xsl = new DOMDocument();
        if (
            $xml->load(PUBLIC_DIR . '/data/menu.xml', LIBXML_NONET) &&
            $xsl->load(PUBLIC_DIR . '/data/menu.xsl', LIBXML_NONET)
        ) {
            $xslt = new XSLTProcessor();
            $xslt->setSecurityPrefs(
                XSL_SECPREF_READ_FILE |
                    XSL_SECPREF_WRITE_FILE |
                    XSL_SECPREF_CREATE_DIRECTORY |
                    XSL_SECPREF_READ_NETWORK |
                    XSL_SECPREF_WRITE_NETWORK,
            );
            $xslt->importStylesheet($xsl);
            $xslt->setParameter('', 'current', $current);
            $result = $xslt->transformToXML($xml);
            if (is_string($result)) {
                return $result;
            }
        }
    }
    $nav = '<nav class="site-nav d-flex" aria-label="Основное меню">';
    foreach (
        [
            'home' => ['index.php', 'Главная'],
            'catalog' => ['catalog.php', 'Каталог'],
            'about' => ['about.php', 'О магазине'],
        ]
        as $id => $x
    ) {
        $nav .=
            '<a href="' .
            $x[0] .
            '"' .
            ($id === $current ? ' aria-current="page"' : '') .
            '>' .
            $x[1] .
            '</a>';
    }
    return $nav . '</nav>';
}
function site_top(
    string $page,
    string $title,
    string $desc,
    bool $private = false,
): void {
    $canonical = getenv('SITE_URL');
    $routes = [
        'home' => '',
        'catalog' => 'catalog.php',
        'about' => 'about.php',
    ];
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: DENY');
    ?><!doctype html><html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(
    $title,
) ?> · lesikk pc</title><meta name="description" content="<?= e($desc) ?>">
<?php if (
    $private
): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<?php if (
    $canonical &&
    filter_var($canonical, FILTER_VALIDATE_URL) &&
    array_key_exists($page, $routes)
): ?><link rel="canonical" href="<?= e(
    rtrim($canonical, '/') . '/' . $routes[$page],
) ?>"><?php endif; ?>
<link rel="icon" href="assets/img/favicon.svg"><link rel="stylesheet" href="assets/vendor/bootstrap.min.css"><link rel="stylesheet" href="assets/css/storefront-v3.css">
<meta name="csrf-token" content="<?= e(csrf()) ?>">
<script src="assets/vendor/jquery.min.js" defer></script><script src="assets/js/script.js" defer></script>
</head><body data-page="<?= e($page) ?>">
<a class="skip" href="#content">Перейти к содержанию</a>
<header class="site-header"><div class="container sp-header">
<a class="logo" href="index.php" aria-label="lesikk pc — главная">lesikk<span> pc</span></a>
<?= navigation($page) ?>
<div class="account-nav"><a class="account-link" href="<?= !empty(
    $_SESSION['user_id']
)
    ? 'account.php'
    : 'signin.php' ?>"><?= !empty($_SESSION['user_id'])
    ? 'Кабинет'
    : 'Войти' ?></a>
<a class="cart-link" href="cart.php" <?= $page === 'cart'
    ? 'aria-current="page"'
    : '' ?>>Корзина <span class="cart-count" aria-label="Количество товаров">0</span></a><a class="admin-link" href="<?= !empty($_SESSION['admin_id']) ? 'admin.php' : 'login.php' ?>">Админка</a></div>
</div></header>
<?php
}
function site_bottom(): void
{
    ?>
<footer class="site-footer"><div class="container footer-inner">
<div><a class="logo" href="index.php" aria-label="lesikk pc — главная">lesikk<span> pc</span></a><p>Компьютеры и периферия</p></div>
<nav aria-label="Навигация в подвале"><a href="catalog.php">Каталог</a><a href="about.php">О магазине</a><a href="cart.php">Корзина</a><a href="login.php">Админка</a></nav>
<small>Учебный магазин. Продажа, оплата и доставка не выполняются.</small>
</div></footer><div id="toast" class="toast" role="status" aria-live="polite"></div></body></html>
<?php
}
