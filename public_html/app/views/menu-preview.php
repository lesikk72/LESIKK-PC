<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
site_top(
    'xml',
    'Меню из XML',
    'Пример преобразования XML-данных с помощью XSLT.',
); ?>
<main id="content" class="container page-body"><div class="page-title"><h1>Меню из XML</h1><p>PHP применяет XSLT и формирует ссылки навигации.</p></div>
<div class="xml-results"><h2>Преобразованный результат</h2><?= navigation(
    'catalog',
) ?><h2>XML-источник</h2><pre><code><?= e(
    (string) file_get_contents(PUBLIC_DIR . '/data/menu.xml'),
) ?></code></pre>
<p><a class="all-link" href="data/menu.xml">Открыть XML</a> · <a class="all-link" href="data/menu.xsl">Открыть XSL</a></p></div>
</main><?php site_bottom(); ?>
