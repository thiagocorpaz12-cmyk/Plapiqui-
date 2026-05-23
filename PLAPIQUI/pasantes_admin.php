<?php
// Conexión a la base de datos
$conn = new mysqli("localhost", "root", "1234", "plapiqui");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Borrar pasante
if (isset($_GET['borrar'])) {
    $id = intval($_GET['borrar']);
    $conn->query("DELETE FROM pasantes WHERE id = $id");
    header("Location: pasantes_admin.php");
    exit();
}

// Insertar pasante
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $proyecto = $_POST['proyecto'];
    $horas = $_POST['horas'];
    $escuela = $_POST['escuela'];

    $sql = "INSERT INTO pasantes (nombre, apellido, proyecto, horas, escuela) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssis", $nombre, $apellido, $proyecto, $horas, $escuela);
    $stmt->execute();
    $stmt->close();
}

// Obtener pasantes
$result = $conn->query("SELECT * FROM pasantes ORDER BY apellido ASC, nombre ASC");
?>

<?php $hide_nav = true; $show_admin_menu = true; $admin_title = 'Administrar Pasantes'; require_once __DIR__ . '/inc/header.php'; ?>

<div class="top-bar">
    <h1>Administrar Pasantes</h1>
</div>

<div class="card contact-container">
    <form method="POST" class="contact-form">
        <div class="form-row">
            <div style="flex:1">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div style="flex:1">
                <label>Apellido:</label>
                <input type="text" name="apellido" required>
            </div>
        </div>
        <div class="form-row">
            <div style="flex:1">
                <label>Proyecto:</label>
                <input type="text" name="proyecto" required>
            </div>
            <div style="flex:1">
                <label>Horas:</label>
                <input type="number" name="horas" min="0" required>
            </div>
        </div>
        <label>Escuela:</label>
        <input type="text" name="escuela" required>
        <div class="form-row">
            <button type="submit" class="btn">Agregar Pasante</button>
            <a href="pasantes.php" target="_blank" class="btn btn-outline">Ver Pasantes</a>
        </div>
    </form>
</div>

<h2 style="text-align:center; color:var(--secondary);">Listado de Pasantes</h2>
<div class="interns-grid">
<?php if ($result->num_rows > 0) { ?>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="intern-card">
            <div class="name"><?= htmlspecialchars($row['nombre']) ?> <?= htmlspecialchars($row['apellido']) ?></div>
            <div class="meta">Proyecto: <?= htmlspecialchars($row['proyecto']) ?> · Horas: <?= htmlspecialchars($row['horas']) ?></div>
            <div class="meta">Escuela: <?= htmlspecialchars($row['escuela']) ?></div>
            <div style="margin-top:8px;text-align:right;">
                <a href="pasantes_admin.php?borrar=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('¿Seguro que querés eliminar este pasante?')">Eliminar</a>
            </div>
        </div>
    <?php } ?>
<?php } else { ?>
    <div class="no-events">No hay pasantes cargados</div>
<?php } ?>
</div>

<div style="max-width:1100px;margin:1rem auto;text-align:center;">
    <a href="admin.php" class="btn btn-outline">Volver</a>
</div>

</body>
</html>
