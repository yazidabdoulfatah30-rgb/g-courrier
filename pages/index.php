<?php
session_start();
// Si l'utilisateur est déjà connecté, on l'envoie direct au dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>G-Courrier - Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f4ff; padding-top: 100px; }
        .card { max-width: 400px; margin: 0 auto; border-radius: 15px; }
    </style>
</head>
<body>

<div class="container">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4">G-Courrier</h3>
        <p class="text-center text-muted">Gestion interne des courriers</p>

        <?php if (isset($_SESSION['login_error'])): ?>
            <div class="alert alert-danger text-center">
                <?= htmlspecialchars($_SESSION['login_error']); ?>
                <?php unset($_SESSION['login_error']); // On efface l'erreur après affichage ?>
            </div>
        <?php endif; ?>

        <form action="../actions/connexion.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Adresse Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
        </form>
    </div>
</div>

</body>
</html>
