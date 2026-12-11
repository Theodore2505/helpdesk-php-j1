<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Exceptions\TicketNotFoundException;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$service = new TicketService(new InMemoryTicketRepository());
$user = new User(1, 'Alice Martin', 'alice@example.com');

$t1 = $service->createTicket('Ecran noir', 'Description', $user);
$t2 = $service->createTicket('Wi-Fi HS', 'Description', $user);
assert(count($service->getAllTickets()) === 2);
assert($service->getTicket($t1->getId())->getTitle() === 'Ecran noir');

$service->closeTicket($t1->getId());
assert($service->getTicket($t1->getId())->getStatus() === 'ferme');

try {
    $service->closeTicket($t1->getId());
    assert(false);
} catch (RuntimeException) {
}

try {
    $service->createTicket('   ', 'Description', $user);
    assert(false);
} catch (InvalidArgumentException) {
}

try {
    $service->getTicket(999);
    assert(false);
} catch (TicketNotFoundException) {
}

$service->deleteTicket($t2->getId());
assert(count($service->getAllTickets()) === 1);

echo "OK\n";