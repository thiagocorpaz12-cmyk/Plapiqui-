<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $inicio = $_POST['inicio'];
    $fin = $_POST['fin'];
    $color = $_POST['color'];

    if (!empty($titulo) && !empty($inicio) && !empty($fin)) {
        $sql = "UPDATE eventos SET titulo=?, descripcion=?, inicio=?, fin=?, color=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $titulo, $descripcion, $inicio, $fin, $color, $id);

        if ($stmt->execute()) {
            header("Location: calendario.php?msg=Evento actualizado correctamente");
            exit();
        } else {
            echo "Error al actualizar el evento.";
        }
    } else {
        echo "Faltan datos obligatorios.";
    }
} else {
    echo "Acceso no válido.";
}
?>
