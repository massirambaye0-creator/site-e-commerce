<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['after_login'] = '../index.php?page=panier';
    header("Location: ../index.php?page=connexion");
    exit();
}

// Vérifier méthode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $quantite = intval($_POST['quantite']);

    if ($quantite < 1) $quantite = 1;

    // Vérifier si le panier existe
    if (!isset($_SESSION['panier'])) $_SESSION['panier'] = [];

    // Mettre à jour la quantité
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]['quantite'] = $quantite;
    }

    header("Location: ../index.php?page=panier");
exit();
}
?>