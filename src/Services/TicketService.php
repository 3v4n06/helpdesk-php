<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    public function __construct(
        private TicketRepository $repository,
        private UserRepository $users
    ) {
    }

    public function createTicket(Ticket $ticket): int
    {
        if (trim($ticket->getTitle()) === '') {
            throw new InvalidArgumentException(
                'Le titre est obligatoire.'
            );
        }

        if (strlen(trim($ticket->getDescription())) < 10) {
            throw new InvalidArgumentException(
                'La description est trop courte.'
            );
        }

        $priorities = [
            'low',
            'normal',
            'high',
            'urgent'
        ];

        if (!in_array(
            $ticket->getPriority(),
            $priorities,
            true
        )) {
            throw new InvalidArgumentException(
                'Priorite invalide.'
            );
        }

        if ($this->users->findById($ticket->getUserId()) === null) {
            throw new InvalidArgumentException(
                "L'auteur du ticket n'existe pas."
            );
        }

        $ticket->changeStatus('open');

        return $this->repository->create($ticket);
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function getTicketsByUser(int $userId): array
    {
        return $this->repository->findByUserId($userId);
    }

    public function getTicket(int $id): array
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new RuntimeException("Le ticket #" . $id . " est introuvable.");
        }

        return $ticket;
    }

    public function changeStatus(int $id, string $status): void
    {
        $row = $this->getTicket($id);

        if ($row['status'] === $status) {
            throw new RuntimeException("Le ticket #" . $id . " a deja ce statut.");
        }

        $ticket = new Ticket(
            (int) $row['id'],
            $row['title'],
            $row['description'],
            $row['priority'],
            $status,
            (int) $row['user_id']
        );

        $this->repository->update($ticket);
    }

    public function deleteTicket(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw new RuntimeException("Impossible de supprimer le ticket #" . $id . " : il est introuvable.");
        }
    }
}