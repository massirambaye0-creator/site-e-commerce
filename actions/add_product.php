<?php
session_start();
require_once '../config.php';
require_once '../database.php'; // getDB() retourne un objet PDO

// Vérifier si l'utilisateur est admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    $_SESSION['error'] = "Accès refusé.";
    header("Location: ../index.php?page=connexion");
    exit();
}

// Vérifier méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php?page=admin");
    exit();
}

// Récupérer et nettoyer les données
$nom = trim($_POST['nom']);
$prix = trim($_POST['prix']);
$description = trim($_POST['description']);

// Vérifier champs vides
if (empty($nom) || empty($prix) || empty($description) || empty($_FILES['image']['name'])) {
    $_SESSION['error'] = "Veuillez remplir tous les champs et choisir une image.";
    header("Location: ../index.php?page=admin");
    exit();
}

// Gestion de l'image
$target_dir = "../assets/images/";
$target_file = $target_dir . basename($_FILES["image"]["name"]);
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Vérifier le format de l'image
$allowed = ['jpg', 'jpeg', 'png', 'gif'];
if (!in_array($imageFileType, $allowed)) {
    $_SESSION['error'] = "Format d'image non autorisé. Seuls JPG, JPEG, PNG, GIF sont acceptés.";
    header("Location: ../index.php?page=admin");
    exit();
}

// Déplacer le fichier uploadé
if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
    $_SESSION['error'] = "Erreur lors de l'upload de l'image.";
    header("Location: ../index.php?page=admin");
    exit();
}

// Insertion dans la base de données
$pdo = getDB();

$stmt = $pdo->prepare("INSERT INTO products (nom, prix, description, image) VALUES (:nom, :prix, :description, :image)");
$result = $stmt->execute([
    ':nom' => $nom,
    ':prix' => $prix,
    ':description' => $description,
    ':image' => basename($_FILES["image"]["name"])
]);

if ($result) {
    $_SESSION['success'] = "Produit ajouté avec succès !";
} else {
    $_SESSION['error'] = "Erreur lors de l'ajout du produit.";
}

header("Location: ../index.php?page=admin");
exit();
?>
