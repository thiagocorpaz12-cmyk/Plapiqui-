<?php
$conn = new mysqli("localhost", "root", "1234", "plapiqui");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Borrar evento
if (isset($_GET['borrar'])) {
    $id = intval($_GET['borrar']);
    $conn->query("DELETE FROM agenda WHERE id = $id");
    header("Location: agenda_admin.php");
    exit();
}

// Insertar evento
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['titulo'])) {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $sql = "INSERT INTO agenda (titulo, descripcion, fecha, hora) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $titulo, $descripcion, $fecha, $hora);
    $stmt->execute();
    $stmt->close();
}

// Obtener eventos
$result = $conn->query("SELECT * FROM agenda ORDER BY fecha ASC, hora ASC");
?>

<?php $hide_nav = true; $show_admin_menu = true; $admin_title = 'Administrar Agenda'; require_once "inc/header.php"; ?>

<div class="top-bar">
    <h1>Administrar Agenda</h1>
</div>

<div class="card event-form">
    <form method="POST" class="event-form">
        <label>Título:</label>
        <input type="text" name="titulo" required>
        <label>Descripción:</label>
        <textarea name="descripcion" rows="4" required></textarea>
        <div class="form-row">
            <div style="flex:1">
                <label>Fecha:</label>
                <input type="date" name="fecha" required>
            </div>
            <div style="flex:1">
                <label>Hora:</label>
                <input type="time" name="hora" required>
            </div>
        </div>
        <div class="form-row">
            <button type="submit" class="btn">Agregar Evento</button>
            <a href="agenda.php" target="_blank" class="btn btn-outline">Ver Agenda</a>
        </div>
    </form>
</div>

<h2 style="text-align:center; color:var(--secondary);">Eventos Programados</h2>

<div class="events-grid">
<?php while ($row = $result->fetch_assoc()) { ?>
    <div class="evento">
        <div class="title"><?= htmlspecialchars($row['titulo']) ?></div>
        <div class="desc"><?= nl2br(htmlspecialchars($row['descripcion'])) ?></div>
        <div class="meta">
            <div><?= $row['fecha'] ?> · <?= $row['hora'] ?></div>
            <div class="menu-actions">
                <a class="btn btn-danger" href="agenda_admin.php?borrar=<?= $row['id'] ?>" onclick="return confirm('¿Seguro que querés eliminar este evento?')">Eliminar</a>
            </div>
        </div>
    </div>
<?php } ?>
</div>

<div style="max-width:1100px;margin:1rem auto;text-align:center;">
    <a href="admin.php" class="btn btn-outline">Volver</a>
</div>

</body>
</html>
