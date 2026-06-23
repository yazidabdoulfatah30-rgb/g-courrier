<?php
session_start();
// Sécurité : si pas connecté, retour à l'index
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require_once '../config/database.php';
require_once '../includes/fonctions.php';

$user_id = $_SESSION['user_id'];
$user_nom = $_SESSION['user_nom'];

// On génère le token CSRF pour le formulaire de cette page
$csrf_token = generateCsrfToken();

// Requête simple pour compter les courriers pour les statistiques
$query_total = $pdo->prepare("SELECT COUNT(*) FROM courriers WHERE cree_par = ?");
$query_total->execute([$user_id]);
$total_courriers = $query_total->fetchColumn();

// Statistique : nombre de courriers Entrants
$query_entrants = $pdo->prepare("SELECT COUNT(*) FROM courriers WHERE cree_par = ? AND type_courrier = 'Entrant'");
$query_entrants->execute([$user_id]);
$total_entrants = $query_entrants->fetchColumn();

// Statistique : nombre de courriers Sortants
$query_sortants = $pdo->prepare("SELECT COUNT(*) FROM courriers WHERE cree_par = ? AND type_courrier = 'Sortant'");
$query_sortants->execute([$user_id]);
$total_sortants = $query_sortants->fetchColumn();

// Statistique : nombre de courriers Urgents ou Très Urgents
$query_urgents = $pdo->prepare("SELECT COUNT(*) FROM courriers WHERE cree_par = ? AND priorite IN ('Urgente', 'Très Urgente')");
$query_urgents->execute([$user_id]);
$total_urgents = $query_urgents->fetchColumn();

// Sélection des 5 derniers courriers enregistrés par l'utilisateur
$query_liste = $pdo->prepare("SELECT * FROM courriers WHERE cree_par = ? ORDER BY id DESC LIMIT 5");
$query_liste->execute([$user_id]);
$courriers = $query_liste->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>G-Courrier - Tableau de bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .sidebar { background-color: #1e3a8a; min-height: 100vh; color: white; padding-top: 20px; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 10px 20px; }
        .sidebar a:hover { background-color: #172e6b; }
        .main-content { padding: 30px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 sidebar">
            <h4 class="text-center mb-4">G-COURRIER</h4>
            <p class="text-center small"><i class="fa fa-user"></i> <?= htmlspecialchars($user_nom) ?></p>
            <hr>
            <a href="dashboard.php"><i class="fa fa-home"></i> Accueil</a>
            <a href="liste_courriers.php"><i class="fa fa-list"></i> Tous les courriers</a>
            <a href="../actions/deconnexion.php" class="text-danger"><i class="fa fa-sign-out-alt"></i> Déconnexion</a>
        </div>

        <div class="col-md-9 col-lg-10 main-content">
            <h2>Mon Tableau de Bord</h2>

            <?php displayFlash(); ?>

            <div class="row my-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white p-3 text-center">
                        <h6>Total courriers</h6>
                        <h2><?= (int) $total_courriers ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white p-3 text-center">
                        <h6><i class="fa fa-inbox"></i> Entrants</h6>
                        <h2><?= (int) $total_entrants ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white p-3 text-center">
                        <h6><i class="fa fa-paper-plane"></i> Sortants</h6>
                        <h2><?= (int) $total_sortants ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white p-3 text-center">
                        <h6><i class="fa fa-exclamation-triangle"></i> Urgents</h6>
                        <h2><?= (int) $total_urgents ?></h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5">
                    <div class="card p-3 shadow-sm">
                        <h4 class="mb-3">Enregistrer un courrier</h4>
                        <form action="../actions/traitement_courrier.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <div class="mb-2">
                                <label class="form-label">Référence</label>
                                <input type="text" name="reference" class="form-control" placeholder="Ex: CR-2026-001" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Type de courrier</label>
                                <select name="type_courrier" class="form-select">
                                    <option value="Entrant">Entrant (Reçu)</option>
                                    <option value="Sortant">Sortant (Envoyé)</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Correspondant</label>
                                <input type="text" name="expediteur_destinataire" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Priorité</label>
                                <select name="priorite" class="form-select">
                                    <option value="Normale">Normale</option>
                                    <option value="Urgente">Urgente</option>
                                    <option value="Très Urgente">Très Urgente</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Date</label>
                                <input type="date" name="date_reception" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Objet / Résumé</label>
                                <textarea name="objet" class="form-control" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100 mt-2">Enregistrer</button>
                        </form>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="card p-3 shadow-sm">
                        <h4 class="mb-3">Mes 5 derniers dépôts</h4>
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Réf.</th>
                                    <th>Type</th>
                                    <th>Correspondant</th>
                                    <th>Priorité</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($courriers)): ?>
                                <tr><td colspan="4" class="text-center text-muted">Aucun courrier enregistré.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($courriers as $row): ?>
                                    <?php
                                        switch ($row['priorite']) {
                                            case 'Urgente':
                                                $couleur_badge = 'warning';
                                                break;
                                            case 'Très Urgente':
                                                $couleur_badge = 'danger';
                                                break;
                                            default:
                                                $couleur_badge = 'secondary';
                                        }
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['reference']) ?></td>
                                        <td><?= htmlspecialchars($row['type_courrier']) ?></td>
                                        <td><?= htmlspecialchars($row['expediteur_destinataire']) ?></td>
                                        <td><span class="badge bg-<?= $couleur_badge ?>"><?= htmlspecialchars($row['priorite']) ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<script src="../assets/js/scripts.js"></script>
</body>
</html>
