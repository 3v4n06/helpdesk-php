<?php require_once __DIR__ . '/badges.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Helpdesk - <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-md navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/index.php">Helpdesk</a>

        <?php if (isset($user)): ?>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNav"
                aria-controls="mainNav"
                aria-expanded="false"
                aria-label="Ouvrir le menu"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/index.php">Tickets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/index.php#nouveau-ticket">Nouveau ticket</a>
                    </li>
                </ul>

                <span class="navbar-text me-3">
                    <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname'], ENT_QUOTES, 'UTF-8') ?>
                    (<?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>)
                </span>
                <a href="/logout.php" class="btn btn-outline-light btn-sm">Deconnexion</a>
            </div>
        <?php endif; ?>
    </div>
</nav>

<main class="container py-4">