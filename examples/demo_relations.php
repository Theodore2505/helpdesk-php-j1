<?php

require_once __DIR__ . '/../tests/TicketTest.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

$user = new User
(
    1, 
    "Camille Laurent", 
    "camille.laurent@exemple.fr", 
    "collaborateur"
);

$technician = new User
(
    2, 
    "Lucas Bernard", 
    "lucas.bernard@exemple.fr", 
    "technicien"
);

$ticket = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Le poste reste bloqué sur l'écran du constructeur",
    $user,
    "haute",
    "ouvert"
);

$ticket->assignTo($technician);

$comment1 = new Comment
(
    1, 
    "J'ai essayé de redémarrer plusieurs fois sans succès.", 
    $user
);

$comment2 = new Comment
(
    2, 
    "Je prends le ticket en charge et je vérifie l'alimentation.", 
    $technician
);

$ticket->addComment($comment1);
$ticket->addComment($comment2);

$ticket->display();