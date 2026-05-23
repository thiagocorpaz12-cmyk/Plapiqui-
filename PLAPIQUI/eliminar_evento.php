<?php
include("conexion.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM eventos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: calendario.php?msg=Evento eliminado correctamente");
        exit();
    } else {
        echo "Error al eliminar el evento.";
    }
} else {
    echo "ID no válido.";
}
?>
