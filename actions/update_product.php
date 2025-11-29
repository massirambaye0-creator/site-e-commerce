<?php
session_start();
require_once '../config.php';
require_once '../database.php';

// Vérifier si l'utilisateur est admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    $_SESSION['error'] = "Accès refusé.";
    header("Location: ../index.php?page=connexion");
    exit();
}

// Vérifier présence ID produit
if (!isset($_POST['id'])) {
    $_SESSION['error'] = "Produit non trouvé.";
    header("Location: ../index.php?page=admin");
    exit();
}

$id = intval($_POST['id']);
$nom = trim($_POST['nom']);
$prix = trim($_POST['prix']);
$description = trim($_POST['description']);

$pdo = getDB();

// Gestion optionnelle de l'image
$image_sql = '';
$params = [
    ':nom' => $nom,
    ':prix' => $prix,
    ':description' => $description,
    ':id' => $id
];

if (!empty($_FILES['image']['name'])) {
    $target_dir = "../assets/images/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    $image_sql = ", image = :image";
    $params[':image'] = basename($_FILES["image"]["name"]);
}

// Mettre à jour le produit
$sql = "UPDATE products SET nom = :nom, prix = :prix, description = :description $image_sql WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$_SESSION['success'] = "Produit mis à jour avec succès.";
header("Location: ../index.php?page=admin");
exit();
?>
