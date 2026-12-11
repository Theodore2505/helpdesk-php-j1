<?php

namespace App\Controllers;

use App\Entities\Ticket;
use App\Entities\User;
use App\Services\TicketService;
use Throwable;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): ?Ticket
    {
        try {
            return $this->ticketService->getTicket($id);
        } catch (Throwable $e) {
            echo '[Erreur] ' . $e->getMessage() . "\n";
            return null;
        }
    }

    public function create(
        string $title,
        string $description,
        User $creator,
        string $priority = 'normale'
    ): ?Ticket {
        try {
            return $this->ticketService->createTicket($title, $description, $creator, $priority);
        } catch (Throwable $e) {
            echo '[Erreur] ' . $e->getMessage() . "\n";
            return null;
        }
    }

    public function close(int $id): ?Ticket
    {
        try {
            return $this->ticketService->closeTicket($id);
        } catch (Throwable $e) {
            echo '[Erreur] ' . $e->getMessage() . "\n";
            return null;
        }
    }
}