<?php require __DIR__ . '/../layout/header.php'; ?>

    <a href="/index.php" class="btn btn-outline-secondary btn-sm mb-4">Retour a la liste</a>

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success">Le statut a ete modifie.</div>
    <?php endif; ?>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($ticket === null): ?>

        <h1 class="mb-3">Ticket introuvable</h1>

    <?php else: ?>

        <h1 class="mb-3">
            Ticket #<?= (int) $ticket['id'] ?> :
            <?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?>
        </h1>

        <div class="card mb-4">
            <div class="card-body">
                <p class="mb-3">
                    Statut : <?= statusBadge($ticket['status']) ?>
                    <span class="ms-3">Priorite : <?= priorityBadge($ticket['priority']) ?></span>
                </p>

                <h2 class="h5">Description</h2>
                <p><?= htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8') ?></p>

                <p class="text-muted small mb-0">
                    Cree le <?= htmlspecialchars($ticket['created_at'], ENT_QUOTES, 'UTF-8') ?>
                    - Modifie le <?= htmlspecialchars($ticket['updated_at'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>
        </div>

        <?php if ($user['role'] === 'technician' || $user['role'] === 'admin'): ?>
            <h2 class="h4 mb-3">Modifier le statut</h2>

            <form method="POST" action="/ticket.php?id=<?= (int) $ticket['id'] ?>" class="row g-2 align-items-end">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"
                >
                <div class="col-sm-6 col-md-4">
                    <label for="status" class="form-label">Nouveau statut</label>
                    <select id="status" name="status" class="form-select">
                        <?php foreach (statusLabels() as $value => $label): ?>
                            <option
                                value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $ticket['status'] === $value ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        Enregistrer
                    </button>
                </div>
            </form>
        <?php endif; ?>

    <?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>