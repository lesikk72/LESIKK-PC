<?php
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit;
}
// Работа с учетными записями. В базе храним хеш пароля.
function find_user(string $email)
{
    $query = db()->prepare(
        'SELECT id,name,email,password_hash FROM users WHERE email=?',
    );
    $query->execute([$email]);
    return $query->fetch();
}
function add_user(string $name, string $email, string $hash): int
{
    db()
        ->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)')
        ->execute([$name, $email, $hash]);
    return (int) db()->lastInsertId();
}
function find_admin(string $email)
{
    $query = db()->prepare('SELECT * FROM admins WHERE email=? LIMIT 1');
    $query->execute([$email]);
    return $query->fetch();
}
function add_admin(string $email, string $hash): void
{
    db()
        ->prepare('INSERT INTO admins(email,password_hash) VALUES(?,?)')
        ->execute([$email, $hash]);
}

// Первый администратор создаётся только один раз.
function has_admin(): bool
{
    return (bool) db()->query('SELECT 1 FROM admins LIMIT 1')->fetchColumn();
}

function create_first_admin(string $email, string $hash): void
{
    $pdo = db();
    $lock = hash('sha256', DB_NAME . ':admin');
    $query = $pdo->prepare('SELECT GET_LOCK(?, 5)');
    $query->execute([$lock]);
    if ((int) $query->fetchColumn() !== 1) {
        throw new RuntimeException('Не удалось получить блокировку');
    }
    try {
        if (has_admin()) {
            throw new DomainException('Администратор уже создан.');
        }
        add_admin($email, $hash);
    } finally {
        $query = $pdo->prepare('SELECT RELEASE_LOCK(?)');
        $query->execute([$lock]);
    }
}
