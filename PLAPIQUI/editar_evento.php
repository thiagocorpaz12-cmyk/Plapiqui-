<?php
include("conexion.php");

if (!isset($_GET['id'])) {
    die("ID no válido.");
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM eventos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Evento no encontrado.");
}

$evento = $result->fetch_assoc();

require_once __DIR__ . '/inc/header.php';
?>

  <h2 style="text-align:center;">✏ Editar Evento</h2>

  <form class="event-form" action="actualizar_evento.php" method="POST">
      <input type="hidden" name="id" value="<?php echo $evento['id']; ?>">
      <input type="text" name="titulo" value="<?php echo htmlspecialchars($evento['titulo']); ?>" required>
      <textarea name="descripcion"><?php echo htmlspecialchars($evento['descripcion']); ?></textarea>
      <div class="row">
          Inicio: <input type="datetime-local" name="inicio" value="<?php echo date('Y-m-d\TH:i', strtotime($evento['inicio'])); ?>" required>
          Fin: <input type="datetime-local" name="fin" value="<?php echo date('Y-m-d\TH:i', strtotime($evento['fin'])); ?>" required>
      </div>
      <div class="row">
          Color:
          <select name="color">
              <option value="#007bff" <?php if($evento['color']=="#007bff") echo "selected"; ?>>Azul</option>
              <option value="#28a745" <?php if($evento['color']=="#28a745") echo "selected"; ?>>Verde</option>
              <option value="#dc3545" <?php if($evento['color']=="#dc3545") echo "selected"; ?>>Rojo</option>
              <option value="#ffc107" <?php if($evento['color']=="#ffc107") echo "selected"; ?>>Amarillo</option>
              <option value="#6f42c1" <?php if($evento['color']=="#6f42c1") echo "selected"; ?>>Violeta</option>
          </select>
      </div>
      <div style="text-align:center;"><button class="btn" type="submit">💾 Guardar Cambios</button></div>
  </form>

  <div style="text-align:center; margin-top:10px;"><a href="calendario_admin.php" class="btn btn-outline">⬅ Volver</a></div>

</body>
</html>
