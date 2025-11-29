<?php
session_start();
require_once '../config.php';
require_once '../database.php'; // Assure-toi que le chemin est correct

// Initialiser PDO
$pdo = getDB();

// Vérifier méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php?page=inscription");
    exit();
}

// Récupérer et nettoyer les données
$nom = trim($_POST['nom']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

// Vérifier que les champs sont remplis
if (empty($nom) || empty($email) || empty($password)) {
    $_SESSION['error'] = "Veuillez remplir tous les champs.";
    header("Location: ../index.php?page=inscription");
    exit();
}

// Vérifier si l'email existe déjà
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute([':email' => $email]);
if ($stmt->rowCount() > 0) {
    $_SESSION['error'] = "Cet email est déjà utilisé.";
    header("Location: ../index.php?page=inscription");
    exit();
}

// Hacher le mot de passe
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insérer le nouvel utilisateur
$stmt = $pdo->prepare("INSERT INTO users (nom, email, password) VALUES (:nom, :email, :password)");
$result = $stmt->execute([
    ':nom' => $nom,
    ':email' => $email,
    ':password' => $hash
]);

if ($result) {
    $_SESSION['success'] = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
    header("Location: ../index.php?page=connexion");
    exit();
} else {
    $_SESSION['error'] = "Erreur lors de la création du compte. Veuillez réessayer.";
    header("Location: ../index.php?page=inscription");
    exit();
}
?>
