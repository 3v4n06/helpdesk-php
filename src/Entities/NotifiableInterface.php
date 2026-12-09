<?php

namespace App\Entities;

interface NotifiableInterface
{
    public function getNotificationMessage(): string;
}