<?php

require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Comment implements NotifiableInterface
{
    private int $id;
    private string $content;
    private User $author;
    private DateTimeImmutable $createdAt;

    public function __construct
    (
        int $id, 
        string $content, 
        User $author, 
        ?DateTimeImmutable $createdAt = null
    )

    {
        if (trim($content) === '') {
            throw new InvalidArgumentException("Le commentaire ne peut pas être vide.");
        }

        $this->id = $id;
        $this->content = $content;
        $this->author = $author;
        $this->createdAt = $createdAt ?? new DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire a ete ajoute.';
    }
}