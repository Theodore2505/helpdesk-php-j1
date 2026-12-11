<?php

namespace App\Entities;

use InvalidArgumentException;

class Ticket
{

    private const ALLOWED_PRIORITIES = [
        'basse',
        'normale',
        'haute',
        'critique',
    ];

    private const ALLOWED_STATUSES = [
        'ouvert',
        'en_cours',
        'ferme',
    ];

    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?User $assignedTechnician = null;

    public function __construct(
        int $id,
        string $title,
        string $description,
        User $creator,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->changeTitle($title);
        $this->description = $description;
        $this->changePriority($priority);
        $this->setStatus($status);
        $this->creator = $creator;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function assignTo(User $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?User
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException("Le titre ne peut pas être vide.");
        }

        $this->title = $newTitle;
    }

    public function changePriority(string $newPriority): void
    {
        if (!in_array($newPriority, self::ALLOWED_PRIORITIES, true)) { 
            throw new InvalidArgumentException("Priorité invalide.");
        }

        $this->priority = $newPriority;
    }

    private function setStatus(string $status): void
    {
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException("Statut invalide.");
        }
        $this->status = $status;
    }

    public function close(): void 
    {
        $this->status = "ferme";
    }
}