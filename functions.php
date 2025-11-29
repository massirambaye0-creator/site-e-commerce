<?php
require_once "database.php";


function renderPage(string $xmlFile, string $xslFile): void
{
    $xmlPath = XML_PATH . $xmlFile;
    $xslPath = XSL_PATH . $xslFile;

    if (!file_exists($xmlPath) || !file_exists($xslPath)) {
        $xmlPath = XML_PATH . "404.xml";
        $xslPath = XSL_PATH . "404.xsl";
    }

    $xml = new DOMDocument();
    $xml->load($xmlPath);

    $xsl = new DOMDocument();
    $xsl->load($xslPath);

    $proc = new XSLTProcessor();
    $proc->importStylesheet($xsl);

    echo $proc->transformToXML($xml);
}


function getAllProducts(): array
{
    $db = getDB();
    $stmt = $db->query("SELECT * FROM products ORDER BY id DESC");
    return $stmt->fetchAll();
}


function getProductById(int $id)
{
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}


function userIsLogged(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin(): bool
{
    return isset($_SESSION['is_admin']) && intval($_SESSION['is_admin']) === 1;
}

function addToCart(int $id): void
{
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = 1;
    } else {
        $_SESSION['cart'][$id] += 1;
    }
}


function cartCount(): int
{
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0;
    }

    $total = 0;
    foreach ($_SESSION['cart'] as $qty) {
        
        $total += intval($qty);
    }
    
}
