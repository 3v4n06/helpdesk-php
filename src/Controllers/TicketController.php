<?php

namespace App\Controllers;

use App\Entities\User;
use App\Services\TicketService;
use InvalidArgumentException;
use RuntimeException;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): array
    {
        try {
            $ticket = $this->ticketService->getTicket($id);

            return ["success" => true, "ticket" => $ticket];
        } catch (RuntimeException $exception) {
            return ["success" => false, "error" => $exception->getMessage()];
        }
    }

    public function create(string $title, string $description, User $requester): array
    {
        try {
            $ticket = $this->ticketService->createTicket($title, $description, $requester);

            return ["success" => true, "ticket" => $ticket];
        } catch (InvalidArgumentException $exception) {
            return ["success" => false, "error" => $exception->getMessage()];
        }
    }

    public function close(int $id): array
    {
        try {
            $ticket = $this->ticketService->closeTicket($id);

            return ["success" => true, "ticket" => $ticket];
        } catch (RuntimeException $exception) {
            return ["success" => false, "error" => $exception->getMessage()];
        }
    }
}