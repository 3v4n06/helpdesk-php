<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Helpdesk - Connexion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-5" style="max-width: 420px;">

    <h1 class="mb-4">Connexion</h1>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/login.php">
        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input
                type="email"
                name="email"
                class="form-control"
                required
            >
        </div>
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input
                type="password"
                name="password"
                class="form-control"
                required
            >
        </div>
        <button class="btn btn-primary w-100">
            Se connecter
        </button>
    </form>

</div>
</body>
</html>