<?php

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

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->changeTitle($title);
        $this->description = $description;
        $this->changePriority($priority);
        $this->status = $status;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTicket1(): void
    {
        $this->display();
    }

    public function getTicket2(): void
    {
        $this->display();
    }

    public function display(): void 
    {
        echo "id : " . $this->id . "\n";
        echo "titre : " . $this->title . "\n";
        echo "description : " . $this->description . "\n";
        echo "priorité : " . $this->priority . "\n";
        echo "status : " . $this->status . "\n";
        echo "-----------------------------\n";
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

    public function close(): void 
    {
        $this->status = "ferme";
    }
}

