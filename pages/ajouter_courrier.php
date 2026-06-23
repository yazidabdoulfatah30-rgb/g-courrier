<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require_once '../includes/fonctions.php';
$csrf_token = generateCsrfToken();
include '../includes/header.php';
?>

<div class="container">
    <h2><i class="fas fa-pen-alt"></i> Nouveau courrier</h2>

    <?php displayFlash(); // Affiche les messages d'erreur/succès ?>

    <form action="../actions/traitement_courrier.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Référence *</label>
                <input type="text" name="reference" class="form-control" placeholder="Ex: CR-2026-001" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Type de courrier *</label>
                <select name="type_courrier" class="form-select" required>
                    <option value="Entrant">Entrant (Reçu)</option>
                    <option value="Sortant">Sortant (Envoyé)</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Correspondant *</label>
                <input type="text" name="expediteur_destinataire" class="form-control" placeholder="Ex: Direction Régionale du Budget" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Priorité</label>
                <select name="priorite" class="form-select">
                    <option value="Normale">Normale</option>
                    <option value="Urgente">Urgente</option>
                    <option value="Très Urgente">Très urgente</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Date de réception / envoi *</label>
                <input type="date" name="date_reception" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Objet / Résumé *</label>
                <textarea name="objet" class="form-control" rows="4" placeholder="Décrivez brièvement l'objet du courrier..." required></textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Enregistrer</button>
                <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
            </div>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
