<?php
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $contrasena = $_POST['contrasena'];

    // Usuario fijo admin para pruebas
    if ($email === "admin@gmail.com" && $contrasena === "1234") {
        $_SESSION['ID_Usuario'] = 0;
        $_SESSION['rol'] = "admin";
        $_SESSION['nombre'] = "Administrador";
        header("Location: admin.php");
        exit();
    }

    $sql = "SELECT * FROM usuarios WHERE email='$email' LIMIT 1";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        if (password_verify($contrasena, $usuario['contrasenia'])) {
            $_SESSION['ID_Usuario'] = $usuario['ID_Usuario'];
            $_SESSION['rol'] = $usuario['rol'];
            $_SESSION['nombre'] = $usuario['nombre'];
            header("Location: inicio.php");
            exit();
        } else {
            $error = "❌ Contraseña incorrecta";
        }
    } else {
        $error = "❌ Usuario no enontrado";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - PLAPIQUI</title>
    <link rel="stylesheet" href="estilos.css">
    <script src="stl_viewer.min.js"></script>
</head>
<body>

    <h1 class="fade-in">Iniciar Sesión</h1>
    <h2 class="fade-in-delay">PLAPIQUI</h2>

    

    <div class="glass-form fade-in-delay2" style="max-width: 380px; margin:auto;">
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST" action="">
            <input type="email" name="email" placeholder="Email" required style="width:100%; padding:10px; border-radius:10px; margin:8px 0;">
            <input type="password" name="contrasena" placeholder="Contraseña" required style="width:100%; padding:10px; border-radius:10px; margin:8px 0;">
            <button type="submit" class="btn">Entrar</button>
        </form>
        <p style="text-align:center; margin-top:12px;">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
    </div>

    <footer class="fade-in-delay4">
        <div class="social-icons">
            <a href="https://www.facebook.com/plapiqui" target="_blank">
                <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook">
            </a>
            <a href="https://www.instagram.com/plapiqui/" target="_blank">
                <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram">
            </a>
        </div>
        <p>© 2025 PLAPIQUI - Innovación y calidad</p>
    </footer>

</body>
</html>
