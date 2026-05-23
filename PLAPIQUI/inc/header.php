<?php
// inc/header.php - common header, styles and navbar
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PLAPIQUI</title>
  <style>
    :root {
      --bg: #0d0f1a;
      --primary: #ff4ecd;
      --secondary: #00f7ff;
      --accent: #ffdb4d;
      --card: #15182b;
      --text: #e5e5e5;
      --shadow: rgba(0, 0, 0, 0.6);
    }

    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: linear-gradient(120deg, var(--bg), #1a1f36, var(--bg));
      background-size: 300% 300%;
      animation: gradientBG 15s ease infinite;
      color: var(--text);
      overflow-x: hidden;
      padding-top: 80px; /* espacio para navbar fija */
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* ===== NAVBAR VIDRIO ===== */
    nav {
      background: rgba(21, 24, 43, 0.6); /* semi transparente */
      backdrop-filter: blur(10px);       /* efecto vidrio */
      -webkit-backdrop-filter: blur(10px);
      box-shadow: 0 4px 20px rgba(0,0,0,0.6);
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    nav ul {
      margin: 0;
      padding: 0;
      list-style: none;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
    }

    nav ul li {
      position: relative;
    }

    nav ul li a {
      display: block;
      padding: 1rem 1.5rem;
      color: var(--text);
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    nav ul li a:hover {
      color: var(--primary);
      text-shadow: 0 0 10px var(--secondary);
    }

    /* Submenús */
    nav ul li ul {
      position: absolute;
      top: 100%;
      left: 0;
      background: rgba(21, 24, 43, 0.9);
      backdrop-filter: blur(8px);
      display: none;
      flex-direction: column;
      min-width: 220px;
      box-shadow: 0 8px 20px var(--shadow);
      border-radius: 0 0 10px 10px;
    }

    nav ul li:hover ul {
      display: flex;
    }

    nav ul li ul li a {
      padding: 0.8rem 1rem;
    }

    nav ul li ul li a:hover {
      background: rgba(255,255,255,0.05);
      color: var(--accent);
    }

    .menu-right {
      margin-left: auto;
    }

    /* ===== TARJETA PRINCIPAL ===== */
    .card {
      background: var(--card);
      border-radius: 20px;
      padding: 2rem;
      margin: 2rem auto;
      max-width: 800px;
      box-shadow: 0 15px 30px var(--shadow),
                  inset 0 0 20px var(--secondary);
      transform-style: preserve-3d;
      transition: transform 0.5s ease;
    }

    .card:hover {
      transform: rotateY(15deg) rotateX(10deg) scale(1.05);
      box-shadow: 0 20px 40px var(--shadow),
                  inset 0 0 30px var(--primary);
    }

    /* ===== FORMAS FLOTANTES ===== */
    .shape {
      position: absolute;
      opacity: 0.15;
      z-index: -1;
      animation: float 12s infinite ease-in-out;
    }

    .shape.circle {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: var(--secondary);
      top: 20%;
      left: 10%;
      animation-duration: 18s;
    }

    .shape.square {
      width: 80px;
      height: 80px;
      background: var(--primary);
      top: 60%;
      left: 80%;
      animation-duration: 15s;
    }

    .shape.triangle {
      width: 0;
      height: 0;
      border-left: 50px solid transparent;
      border-right: 50px solid transparent;
      border-bottom: 90px solid var(--accent);
      top: 40%;
      left: 50%;
      animation-duration: 20s;
    }

    .shape.hexagon {
      width: 100px;
      height: 55px;
      background: var(--primary);
      position: relative;
      margin: 30px 0;
      top: 75%;
      left: 20%;
      animation-duration: 22s;
    }
    .shape.hexagon:before,
    .shape.hexagon:after {
      content: "";
      position: absolute;
      left: 0;
      width: 0;
      border-left: 50px solid transparent;
      border-right: 50px solid transparent;
    }
    .shape.hexagon:before {
      bottom: 100%;
      border-bottom: 30px solid var(--primary);
    }
    .shape.hexagon:after {
      top: 100%;
      width: 0;
      border-top: 30px solid var(--primary);
    }

    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-60px) rotate(180deg); }
    }

    /* ===== TITULOS ===== */
    h1, h2, h3 {
      text-align: center;
      color: var(--secondary);
      text-shadow: 0 0 10px var(--secondary), 0 0 20px var(--primary);
      animation: neonPulse 2s infinite alternate;
    }

    @keyframes neonPulse {
      from { text-shadow: 0 0 5px var(--secondary), 0 0 15px var(--primary); }
      to { text-shadow: 0 0 20px var(--secondary), 0 0 40px var(--primary); }
    }

    /* ===== BOTONES Y FORMULARIOS ===== */
    .btn {
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      color: #0b0b0b;
      padding: 0.6rem 1rem;
      border-radius: 10px;
      border: none;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 8px 24px rgba(0,0,0,0.35);
      transition: transform 0.12s ease, box-shadow 0.12s ease, opacity 0.12s ease;
    }
    .btn:hover { transform: translateY(-3px); box-shadow: 0 14px 36px rgba(0,0,0,0.45); }
    .btn:active { transform: translateY(0); }
    .btn-outline {
      background: transparent;
      border: 1px solid rgba(255,255,255,0.12);
      color: var(--text);
      padding: 0.5rem 0.9rem;
      border-radius: 8px;
    }
    .btn-danger {
      background: linear-gradient(90deg,#ff6b6b,#ff3b3b);
      color: white;
    }

    input[type="text"], input[type="email"], input[type="datetime-local"], textarea, select, input[type="file"] {
      padding: 0.6rem 0.8rem;
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.06);
      background: rgba(255,255,255,0.03);
      color: var(--text);
      width: 100%;
      box-sizing: border-box;
      outline: none;
      transition: box-shadow .12s ease, transform .08s ease;
    }
    input[type="file"] { padding: 0.4rem; }
    input:focus, textarea:focus, select:focus { box-shadow: 0 6px 20px rgba(0,0,0,0.35); }

    .form-row { display:flex; gap:0.6rem; align-items:center; flex-wrap:wrap; }
    .form-inline { display:flex; gap:0.6rem; align-items:center; }
    .top-bar { display:flex; justify-content:space-between; align-items:center; padding:1rem; max-width:1200px; margin:1rem auto; }
    .contact-container { max-width:900px; margin:1rem auto; }

    /* ===== EVENTOS (calendario) ===== */
    .events-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1rem;
      max-width: 1100px;
      margin: 1rem auto;
      padding: 0 1rem;
    }
    .evento {
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-left: 6px solid var(--secondary);
      padding: 1rem;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.45);
      transition: transform 0.12s ease, box-shadow 0.12s ease;
      display: flex;
      flex-direction: column;
      gap: 0.45rem;
    }
    .evento:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(0,0,0,0.55); }
    .evento .title { font-size: 1.05rem; font-weight: 800; color: var(--primary); display:flex; align-items:center; gap:0.6rem; }
    .evento .desc { color: #cfcfcf; font-size: 0.95rem; white-space: pre-wrap; }
    .evento .meta { margin-top: 0.4rem; font-size: 0.9rem; color: #bdbdbd; display:flex; justify-content:space-between; align-items:center; gap:0.6rem; }
    .badge-color { width: 12px; height: 12px; border-radius: 3px; display:inline-block; box-shadow: 0 4px 10px rgba(0,0,0,0.35); }
    .no-events { text-align:center; color: #cfcfcf; padding: 1.4rem; grid-column: 1/-1; }

    /* make add-event form more compact on wide screens */
    .event-form { max-width:900px; margin: 0.6rem auto 1.2rem; display:flex; flex-direction:column; gap:0.6rem; padding:0 1rem; }
    @media (min-width:720px) {
      .event-form .row { display:flex; gap:0.6rem; }
      .event-form input[type="text"], .event-form textarea, .event-form select { flex:1; }
    }

    /* ===== REPOSITORIO: CARPETAS Y ARCHIVOS (panel.php) ===== */
    .folders-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 1rem;
      max-width: 1100px;
      margin: 0.6rem auto 1.4rem;
      padding: 0 1rem;
    }
    .carpeta-card {
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius: 12px;
      padding: 0.9rem;
      display: flex;
      gap: 0.6rem;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 10px 26px rgba(0,0,0,0.45);
      transition: transform 0.12s ease, box-shadow 0.12s ease;
    }
    .carpeta-card:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(0,0,0,0.55); }
    .folder-link { display:flex; align-items:center; gap:0.7rem; text-decoration:none; color:var(--text); width:100%; }
    .folder-icon { font-size:1.8rem; padding:0.2rem 0.4rem; background: rgba(255,255,255,0.02); border-radius:8px; }
    .folder-name { font-weight:700; color:var(--secondary); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }

    .files-list { max-width:1100px; margin:0.6rem auto 2rem; padding:0 1rem; display:flex; flex-direction:column; gap:0.6rem; }
    .file-item { display:flex; align-items:center; justify-content:space-between; gap:0.8rem; background: rgba(255,255,255,0.01); padding:0.6rem 0.8rem; border-radius:10px; box-shadow: 0 6px 18px rgba(0,0,0,0.35); }
    .file-left { display:flex; gap:0.6rem; align-items:center; color:var(--text); }
    .file-left a { color:var(--text); text-decoration:none; font-weight:600; }
    .file-actions { display:flex; gap:0.5rem; align-items:center; }
    .muted { color:#bdbdbd; font-size:0.9rem; }

  /* file item extras */
  .file-icon { width:48px; height:48px; display:flex; align-items:center; justify-content:center; background: rgba(255,255,255,0.02); border-radius:8px; font-size:1.25rem; }
  .file-meta { display:flex; flex-direction:column; gap:4px; min-width:0; }
  .file-meta .file-name { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:480px; }
  .file-size { color:#bdbdbd; font-size:0.9rem; margin-left:8px; }
  .file-thumb { width:64px; height:48px; object-fit:cover; border-radius:6px; background:rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.02); }

    /* ===== AREA: Preguntas / Respuestas ===== */
    .question {
      margin-top:20px;
      padding:15px;
      border-left:5px solid var(--secondary);
      background: rgba(255,255,255,0.02);
      border-radius:8px;
    }
    .question strong { display:block; font-size:1.03rem; color:var(--primary); }
    .answer {
      margin-top:10px;
      padding:12px;
      background: rgba(0,123,255,0.06);
      border-radius:6px;
      color: #e9f4ff;
      line-height:1.5;
    }

    /* ===== CONTACTO: formulario ===== */
    .contact-card {
      max-width:720px;
      margin:2rem auto;
      padding:1.2rem;
    }
    .contact-form label { display:block; margin-top:0.6rem; color:#d8eefe; font-weight:600; }
    .contact-form textarea { min-height:120px; resize:vertical; }
    .contact-form .btn { align-self:flex-start; }

    /* ===== PASANTES ===== */
    .interns-grid {
      display:grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap:1rem;
      max-width:1100px;
      margin:1rem auto 2rem;
      padding:0 1rem;
    }
    .intern-card {
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:12px;
      padding:0.9rem;
      box-shadow:0 10px 26px rgba(0,0,0,0.35);
      display:flex;flex-direction:column;gap:0.4rem;
    }
    .intern-card .name { font-weight:800; color:var(--primary); }
    .intern-card .meta { color:#cfcfcf; font-size:0.95rem; }

    /* ===== NOTICIAS ===== */
    .news-list { max-width:1000px; margin:1rem auto; padding:0 1rem; display:flex; flex-direction:column; gap:1rem; }
    .noticia-card { background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01)); padding:1rem; border-radius:12px; box-shadow:0 10px 26px rgba(0,0,0,0.35); }
    .noticia-card h2 { margin:0 0 0.4rem 0; color:var(--primary); }
    .noticia-card .date { color:#bdbdbd; font-size:0.9rem; margin-bottom:0.6rem; }
    .noticia-card p { color:#dcdcdc; line-height:1.5; }
    .noticia-card .link { color:var(--secondary); font-weight:700; text-decoration:none; }

  /* ===== ADMIN MENU (title + actions) ===== */
  /* Fixed near top so admin pages show the admin menu higher on the screen */
  .admin-menu { position: fixed; top: 12px; left: 0; right: 0; z-index: 1200; background: rgba(21,24,43,0.75); backdrop-filter: blur(6px); border-bottom:1px solid rgba(255,255,255,0.04); }
  .admin-menu .container { max-width:1100px; margin:0 auto; display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:0.4rem 1rem; }
  .admin-menu .left-group { display:flex; align-items:center; gap:0.8rem; }
  .admin-menu .admin-title { color: var(--text); font-weight:800; font-size:1.05rem; }
  .admin-menu .menu-actions { display:flex; gap:0.6rem; align-items:center; flex-wrap:wrap; }
    .admin-menu .menu-actions .btn.active {
      background: linear-gradient(90deg, rgba(255,255,255,0.12), rgba(255,255,255,0.06));
      color: var(--text);
      box-shadow: inset 0 0 18px rgba(0,0,0,0.4);
    }
    .admin-menu .admin-title small { display:block; font-size:0.85rem; color:#bdbdbd; font-weight:500; }
  
    /* Collapsible archivos inside carpeta card using animated max-height measured in JS */
    .carpeta-card { flex-direction: column; align-items: stretch; }
    .carpeta-card .archivos { width: 100%; max-height: 0; overflow: hidden; transition: max-height 0.35s ease; margin-top: 0.6rem; }
    /* files-list inside an expanded card should not be centered with auto margins */
    .carpeta-card .files-list { margin: 0; padding: 0 0.2rem; }
  </style>
</head>
<body>
  <!-- Formas flotantes (puedes remover en páginas que no las necesiten) -->
  <div class="shape circle"></div>
  <div class="shape square"></div>
  <div class="shape triangle"></div>
  <div class="shape hexagon"></div>

  <?php if (!empty($show_admin_menu)): ?>
    <?php $current = basename($_SERVER['PHP_SELF']); ?>
    <div class="admin-menu">
      <div class="container">
          <div class="left-group">
            <a href="admin.php" class="btn btn-outline">Inicio</a>
            <!-- admin title removed to avoid repetition on each admin page -->
          </div>
          <div class="menu-actions">
            <a class="btn <?php echo $current === 'panel_admin.php' ? 'active' : ''; ?>" href="panel_admin.php">Archivos de usuarios</a>
            <a class="btn <?php echo $current === 'calendario_admin.php' ? 'active' : ''; ?>" href="calendario_admin.php">Calendario</a>
            <a class="btn <?php echo $current === 'agenda_admin.php' ? 'active' : ''; ?>" href="agenda_admin.php">Agenda</a>
            <a class="btn <?php echo $current === 'noticias_admin.php' ? 'active' : ''; ?>" href="noticias_admin.php">Innovaciones</a>
            <a class="btn <?php echo $current === 'pasantes_admin.php' ? 'active' : ''; ?>" href="pasantes_admin.php">Pasantes</a>
            <a class="btn btn-outline" href="logout.php">Cerrar sesión</a>
          </div>
        </div>
    </div>
  <?php endif; ?>

  <!-- Navbar -->
  <?php if (empty($hide_nav)): ?>
  <nav>
    <ul>
      <li><a href="inicio.php">Inicio</a></li>
      <li><a href="panel.php">Repositorio 3D</a></li>
      <li><a href="calendario.php">Reuniones</a></li>
      <li><a href="#">Proyectos</a>
        <ul>
          <li><a href="nacionales.php">Nacionales</a></li>
          <li><a href="internacionales.php">Internacionales</a></li>
        </ul>
      </li>
      <li><a href="#">Tendencias</a>
        <ul>
          <li><a href="universidades.php">Universidades</a></li>
          <li><a href="puertos.php">Puertos e Industrias</a></li>
          <li><a href="grafico.php">Línea de Tiempo</a></li>
        </ul>
      </li>
      <li><a href="#">Noticias y Eventos</a>
        <ul>
          <li><a href="agenda.php">Agenda de Congresos</a></li>
          <li><a href="noticias.php">Noticias de Innovación 3D</a></li>
          <li><a href="difusión.php">Difusión de Actividades</a></li>
          <li><a href="camara.php">Vivo</a></li>
        </ul>
      </li>
      <li><a href="area.php">Área</a></li>
      <li><a href="pasantes.php">Pasantes</a></li>
      <li><a href="contacto.php">Contacto</a></li>
      <li class="menu-right"><a href="logout.php">Cerrar Sesión</a></li>
    </ul>
  </nav>
  <?php endif; ?>
