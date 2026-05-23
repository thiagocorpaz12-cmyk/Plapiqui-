<?php
include("conexion.php");

// Manejar eliminación en esta misma página para no navegar afuera
if (isset($_GET['eliminar_evento'])) {
        $id_del = intval($_GET['eliminar_evento']);
        $conn->query("DELETE FROM eventos WHERE id = $id_del");
        // continue rendering the page (no redirect)
}

// Obtener eventos
$sql = "SELECT * FROM eventos ORDER BY inicio";
$result = $conn->query($sql);

// usar header compartido para estilos coherentes
$hide_nav = true; $show_admin_menu = true; $admin_title = 'Calendario - Administración';
require_once __DIR__ . '/inc/header.php';
?>

        <h1>📅 Calendario de Eventos</h1>

  <!-- Formulario para agregar eventos -->
  <form action="guardar_evento.php" method="POST">
          <input type="text" name="titulo" placeholder="Título" required>
          <textarea name="descripcion" placeholder="Descripción"></textarea><br>
          Inicio: <input type="datetime-local" name="inicio" required>
          Fin: <input type="datetime-local" name="fin" required><br>
          Color: 
          <select name="color">
                  <option value="#007bff">Azul</option>
                  <option value="#28a745">Verde</option>
                  <option value="#dc3545">Rojo</option>
                  <option value="#ffc107">Amarillo</option>
                  <option value="#6f42c1">Violeta</option>
          </select>
          <button type="submit" class="btn">➕ Agregar</button>
  </form>

  <hr>

        <h2>Eventos Programados</h2>
        <div class="events-grid">
        <?php
        if ($result->num_rows > 0) {
                        while ($evento = $result->fetch_assoc()) {
                                        // Formatear fechas en formato legible
                                        $inicio_ts = strtotime($evento['inicio']);
                                        $fin_ts = strtotime($evento['fin']);
                                        $inicio_fmt = date('d M Y, H:i', $inicio_ts);
                                        $fin_fmt = date('d M Y, H:i', $fin_ts);
                                        $titulo = htmlspecialchars($evento['titulo']);
                                        $desc = htmlspecialchars($evento['descripcion']);
                                        $color = htmlspecialchars($evento['color']);

                                        ?>
                                        <div class="evento" style="border-left-color: <?php echo $color; ?>;">
                                                <div class="title">
                                                        <span class="badge-color" style="background: <?php echo $color; ?>;"></span>
                                                        <?php echo $titulo; ?>
                                                </div>
                                                <div class="desc"><?php echo nl2br($desc); ?></div>
                                                <div class="meta">
                                                        <div>🕒 <?php echo $inicio_fmt; ?> — <?php echo $fin_fmt; ?></div>
                                                        <div style="display:flex; gap:6px;">
                                                                <a class="btn-outline" href="editar_evento.php?id=<?php echo $evento['id']; ?>">✏ Editar</a>
                                                                <a class="btn-danger" href="calendario_admin.php?eliminar_evento=<?php echo $evento['id']; ?>" onclick="return confirm('¿Seguro que quieres eliminar este evento?')">❌ Eliminar</a>
                                                        </div>
                                                </div>
                                        </div>
                                        <?php
                        }
        } else {
                        echo '<div class="no-events">No hay eventos programados.</div>';
        }
        ?>
        </div>

        <a href="admin.php" class="btn btn-outline">⬅ Volver</a>

</body>
</html>
