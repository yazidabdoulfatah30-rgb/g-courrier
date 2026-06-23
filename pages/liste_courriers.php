<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require_once '../config/database.php';
require_once '../includes/fonctions.php';

$user_id = $_SESSION['user_id'];

// On sélectionne tous les courriers de cet utilisateur
$stmt = $pdo->prepare("SELECT * FROM courriers WHERE cree_par = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$courriers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>G-Courrier - Liste Complète</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light p-4">

<div class="container bg-white p-4 shadow-sm rounded">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fa fa-envelope"></i> Liste de tous les courriers</h2>
        <div>
            <a href="ajouter_courrier.php" class="btn btn-success"><i class="fa fa-plus"></i> Ajouter</a>
            <a href="dashboard.php" class="btn btn-secondary">Retour à l'accueil</a>
        </div>
    </div>

    <?php displayFlash(); ?>

    <div class="mb-3">
        <input type="text" id="searchCourrier" class="form-control" placeholder="🔍 Rechercher par référence, correspondant, objet...">
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>Référence</th>
                <th>Type</th>
                <th>Correspondant</th>
                <th>Objet</th>
                <th>Priorité</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($courriers)): ?>
                <tr><td colspan="7" class="text-center">Aucun courrier enregistré.</td></tr>
            <?php else: ?>
                <?php foreach ($courriers as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['reference']) ?></td>
                    <td><?= htmlspecialchars($row['type_courrier']) ?></td>
                    <td><?= htmlspecialchars($row['expediteur_destinataire']) ?></td>
                    <td><?= htmlspecialchars($row['objet']) ?></td>
                    <td><?= htmlspecialchars($row['priorite']) ?></td>
                    <td><?= htmlspecialchars($row['date_reception']) ?></td>
                    <td>
                        <a href="modifier_courrier.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-warning">
                            <i class="fa fa-edit"></i>
                        </a>
                        <a href="../actions/supprimer_courrier.php?id=<?= (int) $row['id'] ?>"
                           class="btn btn-sm btn-danger btn-delete">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="../assets/js/scripts.js"></script>
</body>
</html>
