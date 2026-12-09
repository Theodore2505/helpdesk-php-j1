<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../examples/demo_notifications.php';

assert($ticket instanceof NotifiableInterface);
assert($comment instanceof NotifiableInterface);

assert($ticket->getNotificationMessage() !== '');
assert($comment->getNotificationMessage() !== '');

echo "Tests notifications OK\n";