<?php
define("SITE_NAME", "Teranga Chic");
define("XML_PATH", __DIR__ . "/data/");
define("XSL_PATH", __DIR__ . "/templates/");

define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "terangachic");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>