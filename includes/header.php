<?php
// includes/header.php
// À inclure APRÈS session_start() dans chaque page protégée
$user_nom = $_SESSION['user_nom'] ?? 'Utilisateur';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G-Courrier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="fas fa-envelope-open-text"></i> G-Courrier
        </a>
        <div class="d-flex align-items-center text-white">
            <span class="me-3"><i class="fas fa-user-circle"></i> <?= htmlspecialchars($user_nom) ?></span>
            <a href="../actions/deconnexion.php" class="btn btn-outline-light btn-sm">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </div>
</nav>
<div class="container-fluid mt-3">
