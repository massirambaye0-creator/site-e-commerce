<?php
session_start();
require_once '../config.php';
require_once '../database.php';

// Vérifier méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php?page=connexion");
    exit();
}

$email = trim($_POST['email']);
$password = trim($_POST['password']);

// Vérifier champs vides
if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Veuillez remplir tous les champs.";
    header("Location: ../index.php?page=connexion");
    exit();
}

$pdo = getDB();

// Préparer la requête PDO
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    // Connexion réussie
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nom'] = $user['nom'];
    $_SESSION['is_admin'] = $user['is_admin'];

    // Redirection vers la page initiale si définie
    if (isset($_SESSION['after_login'])) {
        $redirect = $_SESSION['after_login'];
        unset($_SESSION['after_login']);
        header("Location: $redirect");
    } else {
        header("Location: ../index.php?page=accueil");
    }
    exit();
} else {
    $_SESSION['error'] = "Email ou mot de passe incorrect.";
    header("Location: ../index.php?page=connexion");
    exit();
}
?>
