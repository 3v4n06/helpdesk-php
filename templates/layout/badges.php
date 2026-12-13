<?php

function statusLabels(): array
{
    return [
        'open' => 'Ouvert',
        'in_progress' => 'En cours',
        'resolved' => 'Resolu',
        'closed' => 'Ferme'
    ];
}

function priorityLabels(): array
{
    return [
        'low' => 'Basse',
        'normal' => 'Normale',
        'high' => 'Haute',
        'urgent' => 'Urgente'
    ];
}

function statusBadge(string $status): string
{
    $colors = [
        'open' => 'text-bg-primary',
        'in_progress' => 'text-bg-warning',
        'resolved' => 'text-bg-success',
        'closed' => 'text-bg-secondary'
    ];

    $label = statusLabels()[$status] ?? $status;
    $color = $colors[$status] ?? 'text-bg-light';

    return '<span class="badge ' . $color . '">'
        . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
        . '</span>';
}

function priorityBadge(string $priority): string
{
    $colors = [
        'low' => 'text-bg-secondary',
        'normal' => 'text-bg-info',
        'high' => 'text-bg-warning',
        'urgent' => 'text-bg-danger'
    ];

    $label = priorityLabels()[$priority] ?? $priority;
    $color = $colors[$priority] ?? 'text-bg-light';

    return '<span class="badge ' . $color . '">'
        . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
        . '</span>';
}