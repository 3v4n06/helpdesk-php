<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="mx-auto" style="max-width: 420px;">

        <h1 class="mb-4">Connexion</h1>

        <?php if ($error !== null): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/login.php">
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    required
                >
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    required
                >
            </div>
            <button type="submit" class="btn btn-primary w-100">
                Se connecter
            </button>
        </form>

    </div>

<?php require __DIR__ . '/../layout/footer.php'; ?>