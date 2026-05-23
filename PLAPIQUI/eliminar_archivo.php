<?php
include 'conexion.php';
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Obtener ruta del archivo
    $sql = "SELECT ruta_archivo FROM archivos WHERE ID_Archivos = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $archivo = $result->fetch_assoc();
        $ruta = $archivo['ruta_archivo'];

        // Eliminar archivo del servidor si existe
        if (file_exists($ruta)) {
            unlink($ruta);
        }

        // Eliminar registro en la BD
        $sql_delete = "DELETE FROM archivos WHERE ID_Archivos = $id";
        if ($conn->query($sql_delete) === TRUE) {
            header("Location: admin.php");
            exit();
        } else {
            echo "Error al eliminar archivo: " . $conn->error;
        }
    } else {
        echo "Archivo no encontrado.";
    }
} else {
    echo "ID de archivo no válido.";
}
?>
