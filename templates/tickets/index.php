<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Helpdesk - Tickets</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tickets</h1>
        <div>
            <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname'], ENT_QUOTES, 'UTF-8') ?>
            (<?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>)
            <a href="/logout.php" class="btn btn-outline-secondary btn-sm ms-2">Deconnexion</a>
        </div>
    </div>

    <?php if (isset($_GET['created'])): ?>
        <div class="alert alert-success">Le ticket a ete cree.</div>
    <?php endif; ?>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Statut</th>
                <th>Priorite</th>
                <th>Cree le</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tickets as $ticket): ?>
            <tr>
                <td><?= (int) $ticket['id'] ?></td>
                <td>
                    <a href="/ticket.php?id=<?= (int) $ticket['id'] ?>">
                        <?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </td>
                <td>
                    <?= htmlspecialchars($ticket['status'], ENT_QUOTES, 'UTF-8') ?>
                </td>
                <td>
                    <?= htmlspecialchars($ticket['priority'], ENT_QUOTES, 'UTF-8') ?>
                </td>
                <td>
                    <?= htmlspecialchars($ticket['created_at'], ENT_QUOTES, 'UTF-8') ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2 class="mt-5 mb-3">Nouveau ticket</h2>

    <form method="POST" action="/index.php">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"
        >
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input
                type="text"
                name="title"
                class="form-control"
                required
                maxlength="180"
            >
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea
                name="description"
                class="form-control"
                required
            ></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Priorite</label>
            <select name="priority" class="form-select">
                <option value="low">Basse</option>
                <option value="normal" selected>Normale</option>
                <option value="high">Haute</option>
                <option value="urgent">Urgente</option>
            </select>
        </div>
        <button class="btn btn-primary">
            Creer le ticket
        </button>
    </form>

</div>
</body>
</html>