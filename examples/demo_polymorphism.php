<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../tests/tests_notifications.php';

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . "\n";
}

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