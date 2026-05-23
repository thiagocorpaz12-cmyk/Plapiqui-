<?php
$host = "localhost";
$user = "root";
$pass = "1234";
$db   = "plapiqui";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}
?>
