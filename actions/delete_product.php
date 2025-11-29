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
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "Produit non trouvé.";
    header("Location: ../index.php?page=admin");
    exit();
}

$id = intval($_GET['id']);
$pdo = getDB();

// Supprimer le produit
$stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);

$_SESSION['success'] = "Produit supprimé avec succès.";
header("Location: ../index.php?page=admin");
exit();
?>

