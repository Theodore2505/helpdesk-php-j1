<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Entities\User;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

$alice = new User(1, 'Alice Martin', 'alice@example.com');

$ticket1 = $controller->create('Ecran noir au demarrage', 'Le moniteur reste noir.', $alice, 'haute');
$ticket2 = $controller->create('Probleme de messagerie', 'Impossible de recevoir des e-mails.', $alice, 'normale');

echo "=== Liste initiale des tickets ===\n";
foreach ($controller->index() as $ticket) {
    echo "#{$ticket->getId()} - {$ticket->getTitle()} [{$ticket->getStatus()}]\n";
}

if ($ticket1 !== null) {
    $consulted = $controller->show($ticket1->getId());
    if ($consulted !== null) {
        echo "\n=== Detail du ticket #{$consulted->getId()} ===\n";
        echo "Titre : {$consulted->getTitle()} | Createur : {$consulted->getCreator()->getName()} | Statut : {$consulted->getStatus()}\n";
    }

    $controller->close($ticket1->getId());

    echo "\n=== Liste apres fermeture du ticket #{$ticket1->getId()} ===\n";
    foreach ($controller->index() as $ticket) {
        echo "#{$ticket->getId()} - {$ticket->getTitle()} [{$ticket->getStatus()}]\n";
    }

    echo "\n=== Tentative de seconde fermeture ===\n";
    $controller->close($ticket1->getId());
}

echo "\n=== Tentative de consultation d'un ticket inexistant ===\n";
$controller->show(999);