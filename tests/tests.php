<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

$user = new User
(
    1, 
    "Camille",
    "camille@exemple.fr"
);

$technician = new User
(
    2, 
    "Lucas", 
    "lucas@exemple.fr", 
    "technicien"
);

$ticket = new Ticket
(
    10, 
    "Écran noir", 
    "Pas d'affichage", 
    $user, 
    "normale", 
    "ouvert"
);

assert($ticket->getCreator() === $user);
assert($ticket->getAssignedTechnician() === null);

$ticket->assignTo($technician);

assert($ticket->getAssignedTechnician() === $technician);

$c1 = new Comment
(
    1, 
    "Premier commentaire", 
    $user
);

$c2 = new Comment
(
    2, 
    "Deuxième commentaire", 
    $technician
);

$ticket->addComment($c1);
$ticket->addComment($c2);

assert(count($ticket->getComments()) === 2);
assert($ticket->getComments()[0] === $c1);
assert($ticket->getComments()[1] === $c2);

$ticket->unassign();

assert($ticket->getAssignedTechnician() === null);