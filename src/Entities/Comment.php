<?php

namespace App\Entities;

class Comment implements NotifiableInterface
{
    private int $id;
    private User $author;
    private string $content;
    private Ticket $ticket;

    public function __construct(int $id, User $author, string $content, Ticket $ticket)
    {
        $this->id = $id;
        $this->author = $author;
        $this->content = $content;
        $this->ticket = $ticket;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getContent(): string
    {
        return $this->content;
    }
    
    public function getNotificationMessage(): string
    {
        return "Un nouveau commentaire a ete ajoute au ticket #" . $this->ticket->getId() . ".";
    }
}