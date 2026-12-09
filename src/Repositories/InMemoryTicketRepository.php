<?php

namespace App\Repositories;

use App\Entities\Ticket;

class InMemoryTicketRepository implements TicketRepositoryInterface
{
    private array $tickets = [];

    public function save(Ticket $ticket): Ticket
    {
        $this->tickets[$ticket->getId()] = $ticket;

        return $ticket;
    }

    public function findById(int $id): ?Ticket
    {
        foreach ($this->tickets as $ticket) {
            if ($ticket->getId() === $id) {
                return $ticket;
            }
        }

        return null;
    }

    public function findAll(): array
    {
        return $this->tickets;
    }

    public function delete(int $id): bool
    {
        $found = false;
        $remainingTickets = [];

        foreach ($this->tickets as $ticket) {
            if ($ticket->getId() === $id) {
                $found = true;
            } else {
                $remainingTickets[$ticket->getId()] = $ticket;
            }
        }

        $this->tickets = $remainingTickets;

        return $found;
    }
}