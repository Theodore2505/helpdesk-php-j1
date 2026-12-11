<?php

declare(strict_types=1);

$token = bin2hex(random_bytes(32));
assert(hash_equals($token, $token));
assert(!hash_equals($token, bin2hex(random_bytes(32))));

$escaped = htmlspecialchars('<script>alert("xss")</script>', ENT_QUOTES, 'UTF-8');
assert(!str_contains($escaped, '<script>'));

if (in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    $pdo = new PDO('sqlite::memory:');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('CREATE TABLE tickets (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT)');

    $stmt = $pdo->prepare('INSERT INTO tickets (title) VALUES (:title)');
    $payload = "Bug' OR '1'='1";
    $stmt->execute(['title' => $payload]);

    $row = $pdo->query('SELECT title FROM tickets WHERE id = 1')->fetch(PDO::FETCH_ASSOC);
    assert($row['title'] === $payload);
}

echo "security ok\n";