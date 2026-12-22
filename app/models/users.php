<?php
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
