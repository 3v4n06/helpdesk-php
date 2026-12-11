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

        if (strlen(trim($ticket->getTitle())) > 180) {
            throw new InvalidArgumentException(
                'Le titre ne doit pas depasser 180 caracteres.'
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

    public function getTicketsForUser(array $user): array
    {
        if ($user['role'] === 'user') {
            return $this->getTicketsByUser((int) $user['id']);
        }

        return $this->getAllTickets();
    }

    public function getTicketForUser(int $id, array $user): array
    {
        $ticket = $this->getTicket($id);

        if ($user['role'] === 'user' && (int) $ticket['user_id'] !== (int) $user['id']) {
            throw new RuntimeException("Vous n'avez pas acces a ce ticket.");
        }

        return $ticket;
    }

    public function getTicket(int $id): array
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new RuntimeException("Le ticket #" . $id . " est introuvable.");
        }

        return $ticket;
    }

    public function changeStatus(int $id, string $status, array $user): void
    {
        if ($user['role'] !== 'technician' && $user['role'] !== 'admin') {
            throw new RuntimeException("Vous n'avez pas le droit de modifier le statut d'un ticket.");
        }
        $row = $this->getTicket($id, $user);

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