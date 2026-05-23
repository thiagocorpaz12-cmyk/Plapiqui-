<?php
include 'conexion.php';
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM usuarios WHERE ID_Usuario = $id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $usuario = $result->fetch_assoc();
    } else {
        echo "Usuario no encontrado.";
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $rol = $_POST['rol'];

    $sql_update = "UPDATE usuarios SET nombre='$nombre', email='$email', rol='$rol' WHERE ID_Usuario=$id";

    if ($conn->query($sql_update) === TRUE) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error al actualizar usuario: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
</head>
<body>
    <h2>Editar Usuario</h2>
    <form method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required><br>
        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required><br>
        <label>Rol:</label><br>
        <select name="rol" required>
            <option value="Usuario" <?php if($usuario['rol']=="Usuario") echo "selected"; ?>>Usuario</option>
            <option value="admin" <?php if($usuario['rol']=="admin") echo "selected"; ?>>Administrador</option>
        </select><br><br>
        <button type="submit">Guardar cambios</button>
    </form>
</body>
</html>
