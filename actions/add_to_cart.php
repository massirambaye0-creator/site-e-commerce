<?php
session_start();
require_once "../config.php";
require_once "../database.php";

// Vérifier si un ID produit est présent
if (!isset($_GET['id'])) {
    header("Location: ../index.php?page=produits");
    exit;
}

$product_id = intval($_GET['id']);

// Connexion DB
$conn = getDB();

// Récupérer les infos du produit
$sql = $conn->prepare("SELECT id, nom, prix, image FROM products WHERE id = ?");
$sql->bind_param("i", $product_id);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows === 0) {
    // Produit inexistant
    header("Location: ../index.php?page=produits");
    exit;
}

$product = $result->fetch_assoc();

// Si le panier n'existe pas encore
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Si produit déjà dans panier → on augmente la quantité
if (isset($_SESSION['panier'][$product_id])) {
    $_SESSION['panier'][$product_id]['quantite'] += 1;
} else {
    // Sinon on ajoute un nouveau produit
    $_SESSION['panier'][$product_id] = [
        "id"       => $product['id'],
        "nom"      => $product['nom'],
        "prix"     => $product['prix'],
        "image"    => $product['image'],
        "quantite" => 1
    ];
}

// Redirection vers le panier
header("Location: ../index.php?page=panier");
exit;

?>
