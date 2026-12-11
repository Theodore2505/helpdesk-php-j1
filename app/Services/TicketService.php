<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use InvalidArgumentException;

class TicketService
{
    public function __construct(
        private TicketRepository $repository
    ) {}

    public function createTicket(Ticket $ticket): int
    {
        if (trim($ticket->getTitle()) === '') {
            throw new InvalidArgumentException('Le titre est obligatoire.');
        }

        if (strlen(trim($ticket->getDescription())) < 10) {
            throw new InvalidArgumentException('La description est trop courte.');
        }

        $priorities = ['low', 'normal', 'high', 'urgent'];
        if (!in_array($ticket->getPriority(), $priorities, true)) {
            throw new InvalidArgumentException('Priorité invalide.');
        }

        return $this->repository->create($ticket);
    }

    public function getTickets(): array
    {
        return $this->repository->findAll();
    }

    public function updateStatus(Ticket $ticket, string $newStatus): bool
    {
        $allowedStatuses = ['open', 'in_progress', 'waiting', 'closed'];
        if (!in_array($newStatus, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }

        $ticket->setStatus($newStatus);

        return $this->repository->update($ticket);
    }
}