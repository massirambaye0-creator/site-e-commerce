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

    // Vérifier si le panier existe
    if (isset($_SESSION['panier'][$id])) {
        unset($_SESSION['panier'][$id]);
    }

    header("Location: ../index.php?page=panier");
exit();
}
?>
