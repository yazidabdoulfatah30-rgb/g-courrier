<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérification du mot de passe haché
        if ($user && password_verify($password, $user['mot_de_passe'])) {

            // On régénère l'ID de session pour éviter la fixation de session
            session_regenerate_id(true);

            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_nom']  = $user['nom_complet'];
            $_SESSION['user_role'] = $user['role'];

            header("Location: ../pages/dashboard.php");
            exit();
        }
    }

    $_SESSION['login_error'] = "Email ou mot de passe incorrect.";
    header("Location: ../pages/index.php");
    exit();
}

// Si on accède directement au fichier sans passer par le formulaire
header("Location: ../pages/index.php");
exit();
