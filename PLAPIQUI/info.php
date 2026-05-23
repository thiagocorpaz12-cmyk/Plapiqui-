<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Información - PLAPIQUI</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <h1 class="fade-in">Sobre PLAPIQUI</h1>
    <h2 class="fade-in-delay">CONICET – Bahía Blanca</h2>

    <!-- Imagen destacada profesional -->
    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965936.png"
         alt="Logo PLAPIQUI" class="logo-img fade-in-delay2">
    <p class="subtext fade-in-delay2">Laboratorio de Polímeros y Plásticos Químicos (PLAPIQUI) – Instituto del CONICET en Bahía Blanca.</p>

    <!-- Sección de historia -->
    <section class="info-section fade-in-delay3">
        <div class="info-card">
            <img src="https://cdn-icons-png.flaticon.com/512/2922/2922510.png" alt="Historia">
            <h3>Historia</h3>
            <p>Fundado en los años 90, PLAPIQUI combina experiencia en polímeros con innovación sostenible, convirtiéndose en referente nacional.</p>
        </div>
        <div class="info-card">
            <img src="https://cdn-icons-png.flaticon.com/512/1062/1062413.png" alt="Proyectos">
            <h3>Proyectos</h3>
            <p>Trabajamos en biodegradables, reciclaje químico, nanocompuestos, bioplásticos para envases ecológicos y más.</p>
        </div>
        <div class="info-card">
            <img src="https://cdn-icons-png.flaticon.com/512/3141/3141776.png" alt="Equipo">
            <h3>Equipo</h3>
            <p>Formado por investigadores del CONICET, docentes, becarios y estudiantes de química, química industrial e ingeniería.</p>
        </div>
    </section>

    <!-- Líneas de Investigación -->
    <section class="fade-in-delay3" style="max-width:800px; margin:40px auto; text-align:left;">
        <h3>Líneas de investigación</h3>
        <ul style="text-align: left; line-height: 1.6;">
            <li>Desarrollo de plásticos biodegradables para envases y aplicaciones médicas.</li>
            <li>Reciclaje químico de polímeros posconsumo mediante tecnologías verdes.</li>
            <li>Nanocompuestos avanzados con nanopartículas para mayor resistencia y funcionalidad.</li>
            <li>Biomateriales con aplicaciones en biotecnología y agricultura sustentable.</li>
        </ul>
    </section>

    <!-- Reconocimientos -->
    <section class="info-section fade-in-delay3">
        <div class="info-card">
            <img src="https://cdn-icons-png.flaticon.com/512/190/190411.png" alt="Reconocimientos">
            <h3>Reconocimientos</h3>
            <p>Premios Académicos, publicaciones en revistas internacionales y colaboraciones con industrias líderes.</p>
        </div>
        <div class="info-card">
            <img src="https://cdn-icons-png.flaticon.com/512/3062/3062639.png" alt="Vinculación">
            <h3>Vinculación</h3>
            <p>Aliados con empresas y universidades, impulsando transferencia tecnológica y desarrollo local.</p>
        </div>
        <div class="info-card">
            <img src="https://cdn-icons-png.flaticon.com/512/942/942748.png" alt="Contacto">
            <h3>Contacto</h3>
            <p>plapiqui@conicet.gob.ar | Teléfono: +54 291 123-4567</p>
        </div>
    </section>

    <!-- Galería simulada -->
    <section class="fade-in-delay4" style="display:flex; justify-content:center; gap:15px; flex-wrap:wrap; margin:30px 0;">
        <img src="https://cdn-icons-png.flaticon.com/512/2597/2597211.png" alt="Lab 1" style="width:100px;">
        <img src="https://cdn-icons-png.flaticon.com/512/2597/2597204.png" alt="Lab 2" style="width:100px;">
      
    </section>

    <!-- Mapa embebido -->
    <section class="fade-in-delay4" style="max-width:800px; margin: auto;">
        <h3>Ubicación</h3>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!...TuMapaAquí..." width="100%" height="300" style="border:0; border-radius:15px;" allowfullscreen="" loading="lazy"></iframe>
    </section>

    <!-- Botón para volver al inicio -->
    <div class="fade-in-delay4" style="margin:30px auto; text-align:center;">
        <a href="index.html" class="btn btn-outline">Volver al inicio</a>
    </div>

    <footer class="fade-in-delay4">
        <p>© 2025 PLAPIQUI – CONICET Bahía Blanca</p>
    </footer>
</body>
</html>
