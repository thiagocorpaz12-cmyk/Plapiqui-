<?php
$conn = new mysqli("localhost", "root", "1234", "plapiqui");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM noticias ORDER BY fecha DESC");
?>

<?php require_once __DIR__ . '/inc/header.php'; ?>

<div class="news-list">
  <h1>Últimas Noticias</h1>

  <?php while ($row = $result->fetch_assoc()) {
    $fecha = htmlspecialchars($row['fecha']);
    $titulo = htmlspecialchars($row['titulo']);
    $contenido = nl2br(htmlspecialchars($row['contenido']));
    $enlace = htmlspecialchars($row['enlace']);
  ?>
    <div class="noticia-card">
      <h2><?= $titulo ?></h2>
      <div class="date">📅 <?= $fecha ?></div>
      <p><?= $contenido ?></p>
      <?php if (!empty($enlace)) { ?>
        <p><a class="link" href="<?= $enlace ?>" target="_blank">🔗 Ver más</a></p>
      <?php } ?>
    </div>
  <?php } ?>
</div>

</body>
</html>
