<?php

namespace App\Entities;

class Technician extends User
{
    private string $speciality;

    public function __construct(int $id, string $name, string $email, string $speciality)
    {
        parent::__construct($id, $name, $email);
        $this->speciality = $speciality;
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return "Technicien";
    }
}