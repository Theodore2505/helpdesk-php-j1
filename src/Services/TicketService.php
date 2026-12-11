<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Exceptions\TicketNotFoundException;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    private int $nextId = 1;

    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(
        string $title,
        string $description,
        User $creator,
        string $priority = 'normale'
    ): Ticket {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Le titre du ticket ne peut pas etre vide.');
        }

        if (trim($description) === '') {
            throw new InvalidArgumentException('La description du ticket doit etre renseignee.');
        }

        $ticket = new Ticket(
            $this->nextId++,
            $title,
            $description,
            $creator,
            $priority,
            'ouvert'
        );

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new TicketNotFoundException("Ticket introuvable : identifiant {$id}.");
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === 'ferme') {
            throw new RuntimeException("Le ticket #{$id} est deja ferme.");
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw new TicketNotFoundException("Suppression impossible : ticket #{$id} introuvable.");
        }
    }
}