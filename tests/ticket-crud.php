<?php

declare(strict_types=1);

$tickets = [];

// Create
$tickets[1] = [
    'title' => 'Problème réseau',
    'description' => 'Accès impossible au serveur interne',
    'priority' => 'normal',
    'status' => 'open',
    'user_id' => 1,
];
assert(isset($tickets[1]));

// Read
assert($tickets[1]['title'] === 'Problème réseau');

// Update
$tickets[1]['status'] = 'in_progress';
assert($tickets[1]['status'] === 'in_progress');

// Delete
unset($tickets[1]);
assert(!isset($tickets[1]));

echo "ticket-crud ok\n";