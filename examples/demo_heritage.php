<?php

require_once __DIR__ . '/../tests/tests_heritage.php';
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
    'Rugby'
);

$users = [$client, $technician];

foreach ($users as $user) {
    echo "Rôle : " . $user->getRole() . " | Prénom Nom : " . $user->getDisplayName() . " | Email :" . $user->getEmail() . " | ID : " . $user->getId() . "\n";
}

echo "Spécialité technicien : " . $technician->getSpeciality() . "\n";