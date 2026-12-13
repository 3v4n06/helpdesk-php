<?php require __DIR__ . '/../layout/header.php'; ?>

    <h1 class="mb-4">
        <?= $user['role'] === 'user' ? 'Mes tickets' : 'Tous les tickets' ?>
    </h1>

    <?php if (isset($_GET['created'])): ?>
        <div class="alert alert-success">Le ticket a ete cree.</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            Le ticket n'a pas ete cree : corrigez les champs signales ci-dessous.
        </div>
    <?php elseif ($error !== null): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (empty($tickets)): ?>
        <p class="text-muted">Aucun ticket pour le moment.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Statut</th>
                        <th>Priorite</th>
                        <th>Cree le</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><?= (int) $ticket['id'] ?></td>
                        <td>
                            <?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td><?= statusBadge($ticket['status']) ?></td>
                        <td><?= priorityBadge($ticket['priority']) ?></td>
                        <td>
                            <?= htmlspecialchars($ticket['created_at'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="/ticket.php?id=<?= (int) $ticket['id'] ?>">
                                Consulter
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <h2 class="mt-5 mb-3" id="nouveau-ticket">Nouveau ticket</h2>

    <form method="POST" action="/index.php">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"
        >
        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
                value="<?= htmlspecialchars($old['title'], ENT_QUOTES, 'UTF-8') ?>"
                required
                maxlength="180"
            >
            <?php if (isset($errors['title'])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($errors['title'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea
                id="description"
                name="description"
                class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                rows="4"
                required
            ><?= htmlspecialchars($old['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($errors['description'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label for="priority" class="form-label">Priorite</label>
            <select
                id="priority"
                name="priority"
                class="form-select <?= isset($errors['priority']) ? 'is-invalid' : '' ?>"
            >
                <?php foreach (priorityLabels() as $value => $label): ?>
                    <option
                        value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $old['priority'] === $value ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['priority'])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($errors['priority'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">
            Creer le ticket
        </button>
    </form>

<?php require __DIR__ . '/../layout/footer.php'; ?>