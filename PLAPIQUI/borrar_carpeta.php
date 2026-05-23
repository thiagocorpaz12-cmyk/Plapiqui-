<?php
session_start();
include("conexion.php");

// Solo admin puede borrar
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: panel.php");
    exit();
}

if (isset($_GET['id_carpeta'])) {
    $id_carpeta = intval($_GET['id_carpeta']);

    // Primero borramos los archivos asociados a la carpeta
    $conn->query("DELETE FROM archivos WHERE ID_Carpeta = $id_carpeta");

    // Después borramos la carpeta
    $conn->query("DELETE FROM carpetas WHERE ID_Carpeta = $id_carpeta");

    header("Location: admin.php");
    exit();
} else {
    header("Location: admin.php");
    exit();
}
?>
