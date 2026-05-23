<?php
$conn = new mysqli("localhost", "root", "1234", "plapiqui");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Borrar noticia
if (isset($_GET['borrar'])) {
    $id = intval($_GET['borrar']);
    $conn->query("DELETE FROM noticias WHERE id = $id");
    header("Location: noticias_admin.php");
    exit();
}

// Insertar noticia
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['titulo'])) {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $fecha = $_POST['fecha'];
    $enlace = $_POST['enlace'];

    $sql = "INSERT INTO noticias (titulo, contenido, fecha, enlace) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $titulo, $contenido, $fecha, $enlace);
    $stmt->execute();
    $stmt->close();
}

// Obtener noticias
$result = $conn->query("SELECT * FROM noticias ORDER BY fecha DESC");
?>

<?php $hide_nav = true; $show_admin_menu = true; $admin_title = 'Administrar Noticias'; require_once "inc/header.php"; ?>

<div class="top-bar">
    <h1>Administrar Noticias</h1>
</div>

<div class="card contact-container">
    <form method="POST" class="contact-form">
        <label>Título:</label>
        <input type="text" name="titulo" required>
        <label>Contenido:</label>
        <textarea name="contenido" rows="4" required></textarea>
        <div class="form-row">
            <div style="flex:1">
                <label>Fecha:</label>
                <input type="date" name="fecha" required>
            </div>
            <div style="flex:1">
                <label>Enlace (opcional):</label>
                <input type="url" name="enlace">
            </div>
        </div>
        <div class="form-row">
            <button type="submit" class="btn">Agregar Noticia</button>
            <a href="noticias.php" target="_blank" class="btn btn-outline">Ver Noticias</a>
        </div>
    </form>
</div>

<h2 style="text-align:center; color:var(--secondary);">Noticias Existentes</h2>

<div class="news-list">
<?php while ($row = $result->fetch_assoc()) { ?>
    <div class="noticia-card">
        <h2><?= htmlspecialchars($row['titulo']) ?></h2>
        <div class="date"><?= $row['fecha'] ?></div>
        <p><?= nl2br(htmlspecialchars($row['contenido'])) ?></p>
        <div style="display:flex;gap:8px;justify-content:flex-end;align-items:center;margin-top:8px;">
            <?php if (!empty($row['enlace'])) { ?>
                <a href="<?= $row['enlace'] ?>" target="_blank" class="btn btn-outline">Ver</a>
            <?php } ?>
            <a href="noticias_admin.php?borrar=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('¿Seguro que querés eliminar esta noticia?')">Eliminar</a>
        </div>
    </div>
<?php } ?>
</div>

<div style="max-width:1100px;margin:1rem auto;text-align:center;">
    <a href="admin.php" class="btn btn-outline">Volver</a>
</div>

</body>
</html>
