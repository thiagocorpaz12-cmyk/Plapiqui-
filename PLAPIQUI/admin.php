<?php
session_start();
include("conexion.php");
$hide_nav = true;
$show_admin_menu = true;
$admin_title = 'Bienvenido al menú de administración';
?>

<?php require_once __DIR__ . '/inc/header.php'; ?>

<div class="card" style="max-width:900px;margin-top:2.2rem;">
	<h1>Bienvenido</h1>
	<p style="text-align:center;color:#d8eefe;">Has ingresado al panel de administración. Desde aquí puedes gestionar usuarios, carpetas y archivos. Usa el menú de arriba para navegar entre las secciones.</p>
	
</body>
</html>
