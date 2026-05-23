<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $inicio = $_POST['inicio'];
    $fin = $_POST['fin'];
    $color = $_POST['color'];

    if (!empty($titulo) && !empty($inicio) && !empty($fin)) {
        $sql = "INSERT INTO eventos (titulo, descripcion, inicio, fin, color) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $titulo, $descripcion, $inicio, $fin, $color);

        if ($stmt->execute()) {
            header("Location: calendario.php?msg=Evento agregado correctamente");
            exit();
        } else {
            echo "Error al guardar el evento.";
        }
    } else {
        echo "Faltan datos obligatorios.";
    }
}
?>
