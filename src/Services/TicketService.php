<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(string $title, string $description, User $requester): Ticket
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException("Le titre du ticket est obligatoire.");
        }

        if (trim($description) === '') {
            throw new InvalidArgumentException("La description du ticket est obligatoire.");
        }

        $ticket = new Ticket(null, $title, $description, "normale", "ouvert", $requester->getId());

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new RuntimeException("Le ticket #" . $id . " est introuvable.");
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

        if ($ticket->getStatus() === "ferme") {
            throw new RuntimeException("Le ticket #" . $id . " est deja ferme.");
        }

        $ticket->close();

        return $ticket;
    }

    public function deleteTicket(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw new RuntimeException("Impossible de supprimer le ticket #" . $id . " : il est introuvable.");
        }
    }
}