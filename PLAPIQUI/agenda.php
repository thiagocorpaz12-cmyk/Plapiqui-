<?php
$conn = new mysqli("localhost", "root", "1234", "plapiqui");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM agenda ORDER BY fecha ASC, hora ASC");
?>

<?php require_once __DIR__ . '/inc/header.php'; ?>

<div class="news-list">
  <h1>Próximos Eventos</h1>

  <?php while ($row = $result->fetch_assoc()) {
    $titulo = htmlspecialchars($row['titulo']);
    $fecha = htmlspecialchars($row['fecha']);
    $hora = htmlspecialchars($row['hora']);
    $descripcion = nl2br(htmlspecialchars($row['descripcion']));
  ?>
    <div class="noticia-card">
      <h2><?= $titulo ?></h2>
      <div class="date">📅 <?= $fecha ?> ⏰ <?= $hora ?></div>
      <p><?= $descripcion ?></p>
    </div>
  <?php } ?>
</div>

</body>
</html>
