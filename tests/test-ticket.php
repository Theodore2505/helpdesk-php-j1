<?php

require_once __DIR__ . '/../examples/demo.php';
require_once __DIR__ . '/../src/Ticket.php';

$Ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "description",
    "critique",
    "ouvert"
);

$Ticket2 = new Ticket(
    2,
    "Impossible d’accéder à la messagerie",
    "description",
    "haute",
    "ouvert"
);

$Ticket1->getTicket1();
$Ticket2->getTicket2(); 

$Ticket3 = new Ticket(
    3,
    "Problème imprimante",
    "description",
    "basse",
    "ouvert"
);

echo "Avant modifs \n";
$Ticket3->display();
$Ticket3->changeTitle("Imprimante hors service");
$Ticket3->changePriority("normale");
$Ticket3->close();
echo "Après modifs \n";
$Ticket3->display();