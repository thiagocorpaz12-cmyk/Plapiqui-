<?php require_once __DIR__ . '/inc/header.php'; ?>

  <main>
    <div class="contact-container contact-card">
      <h2>Envíanos un mensaje</h2>
      <form class="contact-form" action="enviar_contacto.php" method="POST">
        <label for="nombre">Nombre completo:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="email">Correo electrónico:</label>
        <input type="email" id="email" name="email" required>

        <label for="asunto">Asunto:</label>
        <input type="text" id="asunto" name="asunto" required>

        <label for="mensaje">Mensaje:</label>
        <textarea id="mensaje" name="mensaje" required></textarea>

        <button type="submit" class="btn">Enviar mensaje</button>
      </form>

      <div class="info" style="margin-top:25px;font-size:14px;line-height:1.6;color:#cfcfcf;">
        <p><strong>Dirección:</strong> Camino La Carrindanga km 7, Bahía Blanca, Argentina</p>
        <p><strong>Teléfono:</strong> +54 (291) 486-1700 (interno 230)</p>
        <p><strong>Email:</strong> contacto@plapiqui.edu.ar</p>
      </div>
    </div>
  </main>
</body>
</html>
