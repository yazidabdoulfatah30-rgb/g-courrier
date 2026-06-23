<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require_once '../config/database.php';
require_once '../includes/fonctions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: liste_courriers.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM courriers WHERE id = ? AND cree_par = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$courrier = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$courrier) {
    setFlash("Courrier introuvable.", "danger");
    header("Location: liste_courriers.php");
    exit();
}

$csrf_token = generateCsrfToken();
include '../includes/header.php';
?>
<div class="container">
    <h2>Modifier le courrier</h2>
    <form action="../actions/traitement_courrier.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
        <input type="hidden" name="id" value="<?= (int) $courrier['id'] ?>">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Référence</label>
                <input type="text" name="reference" class="form-control" value="<?= htmlspecialchars($courrier['reference']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Type</label>
                <select name="type_courrier" class="form-select" required>
                    <option value="Entrant" <?= $courrier['type_courrier'] == 'Entrant' ? 'selected' : '' ?>>Entrant</option>
                    <option value="Sortant" <?= $courrier['type_courrier'] == 'Sortant' ? 'selected' : '' ?>>Sortant</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Correspondant</label>
                <input type="text" name="expediteur_destinataire" class="form-control" value="<?= htmlspecialchars($courrier['expediteur_destinataire']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Priorité</label>
                <select name="priorite" class="form-select">
                    <option value="Normale" <?= $courrier['priorite'] == 'Normale' ? 'selected' : '' ?>>Normale</option>
                    <option value="Urgente" <?= $courrier['priorite'] == 'Urgente' ? 'selected' : '' ?>>Urgente</option>
                    <option value="Très Urgente" <?= $courrier['priorite'] == 'Très Urgente' ? 'selected' : '' ?>>Très urgente</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Date</label>
                <input type="date" name="date_reception" class="form-control" value="<?= htmlspecialchars($courrier['date_reception']) ?>" required>
            </div>
            <div class="col-12 mb-3">
                <label>Objet</label>
                <textarea name="objet" class="form-control" rows="4" required><?= htmlspecialchars($courrier['objet']) ?></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Mettre à jour</button>
        <a href="liste_courriers.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
