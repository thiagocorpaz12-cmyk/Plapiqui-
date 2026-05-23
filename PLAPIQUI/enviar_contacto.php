<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST['nombre']);
    $email = htmlspecialchars($_POST['email']);
    $asunto = htmlspecialchars($_POST['asunto']);
    $mensaje = htmlspecialchars($_POST['mensaje']);


    $destinatario = "contacto@plapiqui.edu.ar"; 


    $titulo = "Contacto desde la web: " . $asunto;


    $contenido = "Has recibido un nuevo mensaje desde el formulario de contacto:\n\n";
    $contenido .= "Nombre: $nombre\n";
    $contenido .= "Email: $email\n";
    $contenido .= "Asunto: $asunto\n\n";
    $contenido .= "Mensaje:\n$mensaje\n";


    $cabeceras = "From: $email\r\n";
    $cabeceras .= "Reply-To: $email\r\n";
    $cabeceras .= "X-Mailer: PHP/" . phpversion();

   
    if (mail($destinatario, $titulo, $contenido, $cabeceras)) {
        echo "<script>alert('Mensaje enviado correctamente. ¡Gracias por contactarnos!'); window.location.href='contacto.php';</script>";
    } else {
        echo "<script>alert('Error al enviar el mensaje. Intenta nuevamente.'); window.location.href='contacto.php';</script>";
    }
} else {
    header("Location: contacto.php");
    exit;
}
?>
