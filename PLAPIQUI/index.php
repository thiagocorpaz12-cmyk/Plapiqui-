<?php
// index.php
// ==============================
// Punto de entrada principal
// ==============================

// Configuración general
define('APP_PATH', __DIR__);

// Archivos comunes
include_once APP_PATH . "/includes/header.php";

// Definimos las páginas válidas
$valid_pages = [
    "home" => "pages/home.php",
    "panel" => "pages/panel.php",
    "contact" => "pages/contact.php"
];

// Obtenemos la página desde la URL (ej: index.php?page=about)
$page = $_GET['page'] ?? 'home';
 
// Validamos que exista la página solicitada
if (array_key_exists($page, $valid_pages)) {
    include_once APP_PATH . "/" . $valid_pages[$page];
} else {
    include_once APP_PATH . "/pages/404.php";
}


include_once APP_PATH . "/includes/footer.php";