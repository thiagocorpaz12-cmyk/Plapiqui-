<?php
// Conexión a la base de datos
$conn = new mysqli("localhost", "root", "1234", "plapiqui");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener pasantes
$result = $conn->query("SELECT * FROM pasantes ORDER BY apellido ASC, nombre ASC");
?>

<?php require_once __DIR__ . '/inc/header.php'; ?>

<h1>Listado de Pasantes</h1>

<?php if ($result->num_rows > 0) { ?>
    <div class="interns-grid">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="intern-card">
                <div class="name"><?= htmlspecialchars($row['apellido'] . ', ' . $row['nombre']) ?></div>
                <div class="meta">Proyecto: <?= htmlspecialchars($row['proyecto']) ?></div>
                <div class="meta">Horas: <?= htmlspecialchars($row['horas']) ?> — Escuela: <?= htmlspecialchars($row['escuela']) ?></div>
            </div>
        <?php } ?>
    </div>
<?php } else { ?>
        <p class="mensaje">No hay pasantes cargados por el momento.</p>
<?php } ?>

<a href="inicio.php" class="btn btn-outline">volver</a>

</body>
</html>
