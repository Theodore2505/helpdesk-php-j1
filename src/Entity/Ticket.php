<?php

require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Ticket implements NotifiableInterface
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

    private array $comments = [];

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
        $this->status = $status;
        $this->creator = $creator;
        $this->comments = [];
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

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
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
        echo "créateur : " . $this->creator->getName() . "\n";
        echo "technicien : " . ($this->assignedTechnician->getName() ?? "aucun") . "\n";
        echo "commentaires : (" . count($this->comments) . ") :\n";
        foreach($this->comments as $comment) {
            echo " - [" . $comment->getAuthor()->getName() . "] " . $comment->getContent() . "\n";
        }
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

    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' " ' . $this->title . '" est actuellement ' . $this->status . '.';
    }
}
