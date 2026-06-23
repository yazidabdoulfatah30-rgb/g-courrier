<?php
session_start();
require_once '../config/database.php';
require_once '../includes/fonctions.php';

// Sécurité de base : si pas connecté, on bloque
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérification du token CSRF
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        setFlash("Erreur de sécurité : formulaire invalide. Merci de réessayer.", "danger");
        header("Location: ../pages/dashboard.php");
        exit();
    }

    // Récupération et nettoyage des données
    $reference = trim($_POST['reference']);
    $type_courrier = $_POST['type_courrier'];
    $expediteur_destinataire = trim($_POST['expediteur_destinataire']);
    $objet = trim($_POST['objet']);
    $priorite = $_POST['priorite'];
    $date_reception = $_POST['date_reception'];
    $cree_par = $_SESSION['user_id'];

    // Validation simple côté serveur
    if (empty($reference) || empty($expediteur_destinataire) || empty($objet)) {
        setFlash("Merci de remplir tous les champs obligatoires.", "danger");
        header("Location: ../pages/dashboard.php");
        exit();
    }

    $types_valides = ['Entrant', 'Sortant'];
    $priorites_valides = ['Normale', 'Urgente', 'Très Urgente'];

    if (!in_array($type_courrier, $types_valides) || !in_array($priorite, $priorites_valides)) {
        setFlash("Valeur invalide pour le type ou la priorité.", "danger");
        header("Location: ../pages/dashboard.php");
        exit();
    }

    try {
        if (!empty($_POST['id'])) {
            // Mise à jour du courrier existant
            $id = (int) $_POST['id'];
            $sql = "UPDATE courriers SET reference = :reference, type_courrier = :type_courrier, 
                    expediteur_destinataire = :expediteur_destinataire, objet = :objet, 
                    priorite = :priorite, date_reception = :date_reception 
                    WHERE id = :id AND cree_par = :cree_par";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':reference' => $reference,
                ':type_courrier' => $type_courrier,
                ':expediteur_destinataire' => $expediteur_destinataire,
                ':objet' => $objet,
                ':priorite' => $priorite,
                ':date_reception' => $date_reception,
                ':cree_par' => $cree_par,
                ':id' => $id
            ]);
            setFlash("Courrier mis à jour avec succès.");
            header("Location: ../pages/liste_courriers.php");
            exit();
        }

        // Insertion d'un nouveau courrier
        $sql = "INSERT INTO courriers (reference, type_courrier, expediteur_destinataire, objet, priorite, date_reception, cree_par) 
                VALUES (:reference, :type_courrier, :expediteur_destinataire, :objet, :priorite, :date_reception, :cree_par)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':reference' => $reference,
            ':type_courrier' => $type_courrier,
            ':expediteur_destinataire' => $expediteur_destinataire,
            ':objet' => $objet,
            ':priorite' => $priorite,
            ':date_reception' => $date_reception,
            ':cree_par' => $cree_par
        ]);

        setFlash("Courrier enregistré avec succès.");
        header("Location: ../pages/dashboard.php");
        exit();

    } catch (PDOException $e) {
        // Si la référence existe déjà (Code d'erreur SQL 23000 = contrainte unique violée)
        if ($e->getCode() == 23000) {
            setFlash("Cette référence existe déjà. Veuillez utiliser un autre numéro.", "danger");
        } else {
            setFlash("Erreur lors de l'enregistrement.", "danger");
        }
        header("Location: ../pages/dashboard.php");
        exit();
    }
}

header("Location: ../pages/dashboard.php");
exit();
