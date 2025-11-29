<?php
require_once "config.php";
require_once "functions.php";

$page = isset($_GET['page']) ? $_GET['page'] : "accueil";

$routes = [
    "accueil"       => ["accueil.xml", "accueil.xsl"],
    "produits"      => ["produits.xml", "produits.xsl"],
    "connexion"     => ["connexion.xml", "connexion.xsl"],
    "inscription"   => ["inscription.xml", "inscription.xsl"],
    "contact"       => ["contact.xml", "contact.xsl"],
    "apropos"       => ["apropos.xml", "apropos.xsl"],
    "panier"        => ["panier.xml", "panier.xsl"],
    "admin"         => ["admin.xml", "admin.xsl"]
];

if (!isset($routes[$page])) {
    $page = "404";
    $routes["404"] = ["404.xml", "404.xsl"];
}

if ($page === "admin" && !isAdmin()) {
    header("Location: index.php?page=connexion");
    exit;
}

renderPage($routes[$page][0], $routes[$page][1]);
?>
