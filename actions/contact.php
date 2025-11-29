<?php
session_start();
require_once '../config.php';
require_once '../database.php'; // getDB() retourne un objet PDO

// Vérifier méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php?page=contact");
    exit();
}

// Récupérer et nettoyer les données
$nom = trim($_POST['nom']);
$email = trim($_POST['email']);
$message = trim($_POST['message']);

// Vérifier champs vides
if (empty($nom) || empty($email) || empty($message)) {
    $_SESSION['error'] = "Veuillez remplir tous les champs.";
    header("Location: ../index.php?page=contact");
    exit();
}

// Connexion à la base
$pdo = getDB();

// Préparer la requête PDO
$sql = "INSERT INTO contact_messages (nom, email, message) VALUES (:nom, :email, :message)";
$stmt = $pdo->prepare($sql);

if ($stmt->execute([
    ':nom' => $nom,
    ':email' => $email,
    ':message' => $message
])) {
    $_SESSION['success'] = "Votre message a été envoyé avec succès. Merci !";
} else {
    $_SESSION['error'] = "Erreur lors de l'envoi du message. Veuillez réessayer.";
}

// Retour à la page contact
header("Location: ../index.php?page=contact");
exit();
?>
