<?php

require_once __DIR__ . '/src/Ticket.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Le poste de travail reste bloqué au démarrage",
    "haute",
    "ouvert"
);

$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "Déconnexions fréquentes sur le réseau interne",
    "normale",
    "ouvert"
);

$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "Erreur d'authentification sur la boîte mail",
    "critique",
    "ouvert"
);

echo "État initial des tickets\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();

$ticket2->changePriority("haute");

$ticket1->changeTitle("Ordinateur ne démarre plus - alimentation HS");

$ticket3->close();

echo "État final des tickets\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();