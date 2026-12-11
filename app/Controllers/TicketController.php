<?php

namespace App\Controllers;

use App\Entities\Ticket;
use App\Services\TicketService;
use InvalidArgumentException;

class TicketController
{
    public function __construct(
        private TicketService $service
    ) {}

    public function store(): void
    {
        try {
            $userId = (int) ($_SESSION['user']['id'] ?? 0);
            $ticket = new Ticket(
                null,
                $_POST['title'] ?? '',
                $_POST['description'] ?? '',
                $_POST['priority'] ?? 'normal',
                'open',
                $userId
            );

            $this->service->createTicket($ticket);
            header('Location: /index.php?created=1');
            exit;
        } catch (InvalidArgumentException $e) {
            echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        }
    }
}