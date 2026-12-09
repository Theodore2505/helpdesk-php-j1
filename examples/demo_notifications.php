<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . "\n";
}

// Exemple d'objets (adapte les arguments des constructeurs selon tes classes)
$client = new Client
(
    1, 
    'Alice Martin', 
    'alice@example.com'
);

$ticket = new Ticket
(
    12, 
    'Connexion impossible', 
    'Détail',
    $client,
    'haute',
    'ouvert'
);

$comment = new Comment
(
    1, 
    'Première analyse effectuée.', 
    $client, 
    new DateTimeImmutable(),
    12
);

displayNotification($ticket);
displayNotification($comment);

$items = [
    $ticket,
    $comment,
];

foreach ($items as $item) {
    displayNotification($item);
}