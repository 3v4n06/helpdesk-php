<?php

namespace App\Entities;

use InvalidArgumentException;

class Ticket implements NotifiableInterface
{
    private ?int $id;
    private string $title;
    private string $priority;
    private string $status;
    private string $description;

    private int $userId;
    private ?Technician $assignedTechnician = null;   
    private array $comments = [];               

    public function __construct(
        ?int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        int $userId
    ) {
        $this->id = $id;
        $this->changeTitle($title);
        $this->description = $description;
        $this->changePriority($priority);
        $this->changeStatus($status);
        $this->userId = $userId;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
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

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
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



    public function display(): void
        {
            echo "Ticket " . $this->id;
            echo "Titre : " . $this->title;
            echo "Description : " . $this->description;
            echo "Priorite : " . $this->priority;
            echo "Etat : " . $this->status;
            echo "Createur : utilisateur #" . $this->userId;

            if ($this->assignedTechnician === null) {
                echo "Technicien : aucun";
            } else {
                echo "Technicien : " . $this->assignedTechnician->getName();
            }

            echo "Commentaires : " . count($this->comments);
            foreach ($this->comments as $comment) {
                echo "  - " . $comment->getAuthor()->getName() . " : " . $comment->getContent();
            }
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
        $allowedPriorities = ['low', 'normal', 'high', 'urgent'];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        $this->priority = $priority;
    }

    public function changeStatus(string $status): void
    {
        $allowedStatuses = ['open', 'in_progress', 'resolved', 'closed'];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }

        $this->status = $status;
    }

    public function close(): void
    {
        $this->status = "closed";
    }

    public function getNotificationMessage(): string
    {
        return "Le ticket #" . $this->id . " \"" . $this->title . "\" est actuellement " . $this->status . ".";
    }
}
