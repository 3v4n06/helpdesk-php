<?php

class Ticket
{
    private int $id;
    private string $title;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->changeStatus($status);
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


    public function display(): void
    {
        echo "Ticket " . $this->id;
        echo "Titre : " . $this->title;
        echo "Priorite : " . $this->priority;
        echo "Etat : " . $this->status;
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Titre vide.');
        }

        $this->title = $newTitle;
    }

    public function changePriority(string $priority): void
    {
        $allowedPriorities = ['basse', 'normale', 'haute', 'critique'];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        $this->priority = $priority;
    }

    public function changeStatus(string $status): void
    {
        $allowedStatuses = ['ouvert', 'en_cours', 'ferme'];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }

        $this->status = $status;
    }

    public function close(): void
    {
        $this->status = "ferme";
    }
}
