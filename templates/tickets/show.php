<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Helpdesk - Ticket</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">

    <a href="/index.php" class="btn btn-outline-secondary btn-sm mb-4">Retour a la liste</a>

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success">Le statut a ete modifie.</div>
    <?php endif; ?>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($ticket !== null): ?>

        <h1 class="mb-3">
            #<?= (int) $ticket['id'] ?>
            <?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?>
        </h1>

        <p><?= htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8') ?></p>

        <ul>
            <li>Statut : <?= htmlspecialchars($ticket['status'], ENT_QUOTES, 'UTF-8') ?></li>
            <li>Priorite : <?= htmlspecialchars($ticket['priority'], ENT_QUOTES, 'UTF-8') ?></li>
            <li>Cree le : <?= htmlspecialchars($ticket['created_at'], ENT_QUOTES, 'UTF-8') ?></li>
            <li>Modifie le : <?= htmlspecialchars($ticket['updated_at'], ENT_QUOTES, 'UTF-8') ?></li>
        </ul>

        <?php if ($user['role'] === 'technician' || $user['role'] === 'admin'): ?>
            <h2 class="mt-4 mb-3">Modifier le statut</h2>

            <form method="POST" action="/ticket.php?id=<?= (int) $ticket['id'] ?>">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"
                >
                <div class="mb-3">
                    <select name="status" class="form-select">
                        <option value="open">Ouvert</option>
                        <option value="in_progress">En cours</option>
                        <option value="resolved">Resolu</option>
                        <option value="closed">Ferme</option>
                    </select>
                </div>
                <button class="btn btn-primary">
                    Enregistrer
                </button>
            </form>
        <?php endif; ?>

    <?php endif; ?>

</div>
</body>
</html>