<?php

namespace App\Controllers;

use App\Entities\Ticket;
use App\Services\TicketService;
use InvalidArgumentException;
use PDOException;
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
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            return ["success" => false, "error" => "Erreur technique lors de la consultation."];
        } catch (RuntimeException $exception) {
            return ["success" => false, "error" => $exception->getMessage()];
        }
    }

    public function create(string $title, string $description, string $priority, int $userId): array
    {
        try {
            $ticket = new Ticket(null, $title, $description, $priority, "open", $userId);

            $id = $this->ticketService->createTicket($ticket);

            return ["success" => true, "id" => $id];
        } catch (InvalidArgumentException $exception) {
            return ["success" => false, "error" => $exception->getMessage()];
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            return ["success" => false, "error" => "Erreur technique lors de l'enregistrement."];
        }
    }

    public function changeStatus(int $id, string $status): array
    {
        try {
            $this->ticketService->changeStatus($id, $status);

            return ["success" => true];
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            return ["success" => false, "error" => "Erreur technique lors de la modification."];
        } catch (InvalidArgumentException $exception) {
            return ["success" => false, "error" => $exception->getMessage()];
        } catch (RuntimeException $exception) {
            return ["success" => false, "error" => $exception->getMessage()];
        }
    }
}