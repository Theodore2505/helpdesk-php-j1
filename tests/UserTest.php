<?php

require_once __DIR__ . '/../examples/demo_inheritance.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';

$client = new Client
(
    1, 
    'Alice Martin', 
    'alice@example.com'
);

$technician = new Technician
(
    2, 
    'Antoine Dupont', 
    'antoine@example.com', 
    'Réseau'
);

assert($client instanceof User);
assert($technician instanceof User);

assert($client->getName() === 'Alice Martin');
assert($client->getEmail() === 'alice@example.com');
assert($client->getRole() === 'Client');

assert($technician->getName() === 'Antoine Dupont');
assert($technician->getEmail() === 'antoine@example.com');
assert($technician->getRole() === 'Technicien');
assert($technician->getSpeciality() === 'Réseau');

echo "OK\n";