<?php
session_start();
require_once '../config.php';
require_once '../database.php'; // getDB() retourne un objet PDO

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    $_SESSION['after_login'] = '../index.php?page=panier';
    header("Location: ../index.php?page=connexion");
    exit();
}

// Vérifier si le panier n'est pas vide
if (empty($_SESSION['panier'])) {
    $_SESSION['error'] = "Votre panier est vide.";
    header("Location: ../index.php?page=panier");
    exit();
}

// Récupérer les informations utilisateur (adresse)
if (!isset($_POST['adresse']) || empty(trim($_POST['adresse']))) {
    $_SESSION['error'] = "Veuillez saisir votre adresse pour finaliser la commande.";
    header("Location: ../index.php?page=panier");
    exit();
}

$adresse = trim($_POST['adresse']);
$user_id = $_SESSION['user_id'];

$pdo = getDB();

try {
    // Commencer la transaction
    $pdo->beginTransaction();

    // ⿡ Insérer la commande dans la table orders
    $sql_order = "INSERT INTO orders (user_id, adresse, statut) VALUES (:user_id, :adresse, 'En attente')";
    $stmt_order = $pdo->prepare($sql_order);
    $stmt_order->execute([
        ':user_id' => $user_id,
        ':adresse' => $adresse
    ]);

    // Récupérer l'ID de la commande insérée
    $order_id = $pdo->lastInsertId();

    // ⿢ Insérer les détails dans order_details
    $sql_details = "INSERT INTO order_details (order_id, product_id, prix_unitaire) VALUES (:order_id, :product_id, :prix_unitaire)";
    $stmt_details = $pdo->prepare($sql_details);

    foreach ($_SESSION['panier'] as $product_id => $item) {
        $stmt_details->execute([
            ':order_id' => $order_id,
            ':product_id' => $product_id,
            ':prix_unitaire' => $item['prix']
        ]);
    }

    // Valider la transaction
    $pdo->commit();

    // Vider le panier
    unset($_SESSION['panier']);

    $_SESSION['success'] = "Commande validée avec succès ! Votre numéro de commande est #$order_id.";
    header("Location: ../index.php?page=produits");
    exit();

} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['error'] = "Erreur lors de la validation de la commande : " . $e->getMessage();
    header("Location: ../index.php?page=panier");
    exit();
}
?>
