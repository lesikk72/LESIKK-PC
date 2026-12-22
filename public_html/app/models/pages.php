<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Сохраняем страницу и счетчик посещений.
function get_about_page(): array
{
    return db()
        ->query("SELECT title,description,body FROM pages WHERE slug='about'")
        ->fetch() ?:
        [];
}
function save_about_page(array $fields): void
{
    db()
        ->prepare(
            "UPDATE pages SET title=?,description=?,body=? WHERE slug='about'",
        )
        ->execute($fields);
}
function add_view(string $day, string $page): void
{
    db()
        ->prepare(
            'INSERT INTO page_views(day,page,views) VALUES(?,?,1) ON DUPLICATE KEY UPDATE views=views+1',
        )
        ->execute([$day, $page]);
}
function get_visit_stats(): array
{
    return db()
        ->query(
            "SELECT day,SUM(CASE WHEN page='visit' THEN views ELSE 0 END) AS visits,SUM(CASE WHEN page<>'visit' THEN views ELSE 0 END) AS views FROM page_views GROUP BY day ORDER BY day DESC LIMIT 14",
        )
        ->fetchAll();
}
