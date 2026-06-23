<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/index.php");
    exit();
}
require_once '../config/database.php';
require_once '../includes/fonctions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM courriers WHERE id = ? AND cree_par = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);

    if ($stmt->rowCount() > 0) {
        setFlash("Courrier supprimé avec succès.");
    } else {
        setFlash("Courrier introuvable ou déjà supprimé.", "danger");
    }
} else {
    setFlash("ID invalide.", "danger");
}

header("Location: ../pages/liste_courriers.php");
exit();
