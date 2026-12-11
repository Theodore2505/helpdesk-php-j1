<?php

declare(strict_types=1);

$hash = password_hash('MotDePasseTest123!', PASSWORD_DEFAULT);
assert(password_verify('MotDePasseTest123!', $hash));
assert(!password_verify('MauvaisMotDePasse', $hash));

$session = [];
assert(!isset($session['user']));

$session['user'] = [
    'id' => 1,
    'firstname' => 'Jean',
    'lastname' => 'Dupont',
    'email' => 'jean@example.com',
    'role' => 'user',
];
assert($session['user']['role'] === 'user');

$session = [];
assert(empty($session));

echo "authentification ok\n";