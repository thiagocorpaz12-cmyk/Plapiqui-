<?php
session_start();
require_once "conexion.php";

// Borrar archivo individual
if (isset($_GET['borrar_archivo'])) {
    $id_archivo = intval($_GET['borrar_archivo']);
    $sql = "SELECT ruta_archivo FROM archivos WHERE ID_Archivos = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_archivo);
    $stmt->execute();
    $resultado = $stmt->get_result()->fetch_assoc();

    if ($resultado) {
        $ruta = $resultado['ruta_archivo'];
        if (file_exists($ruta)) {
            unlink($ruta); // Borrar físicamente
        }
        $conn->query("DELETE FROM archivos WHERE ID_Archivos = $id_archivo");
        header('Location: panel_admin.php');
        exit();
    }
}

// Subir archivo
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id_carpeta'])) {
    $id_carpeta = intval($_POST['id_carpeta']);
    $archivo = $_FILES['archivo'];

    if ($archivo['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = basename($archivo['name']);
        $ruta_carpeta = "uploads/" . $id_carpeta;

        // Crear carpeta si no existe
        if (!is_dir($ruta_carpeta)) {
            mkdir($ruta_carpeta, 0777, true);
        }

        $ruta_final = $ruta_carpeta . "/" . $nombre_archivo;

        if (move_uploaded_file($archivo['tmp_name'], $ruta_final)) {
            $sql = "INSERT INTO archivos (ID_Usuarios, nombre_archivo, ruta_archivo, fecha_subida, ID_Carpeta)
                VALUES (?, ?, ?, NOW(), ?)";
            $stmt = $conn->prepare($sql);
            $id_usuario_subida = isset($_POST['id_usuario']) ? intval($_POST['id_usuario']) : 0;
            $stmt->bind_param("issi", $id_usuario_subida, $nombre_archivo, $ruta_final, $id_carpeta);
            $stmt->execute();
            header('Location: panel_admin.php');
            exit();
        } else {
            echo "Error al mover el archivo";
        }
    } else {
        echo "Error al subir el archivo";
    }
}

// Buscador
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

$sql = "SELECT carpetas.ID_Carpeta, carpetas.nombre_carpeta, carpetas.fecha_creacion, usuarios.nombre, usuarios.ID_Usuario AS usuario_id
    FROM carpetas
    INNER JOIN usuarios ON carpetas.ID_Usuario = usuarios.ID_Usuario
    WHERE usuarios.nombre LIKE ? OR carpetas.nombre_carpeta LIKE ?
    ORDER BY carpetas.fecha_creacion DESC";

$stmt = $conn->prepare($sql);
$like = "%$busqueda%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$result = $stmt->get_result();

// Función para obtener archivos
function obtenerArchivos($conn, $id_carpeta) {
    $sql = "SELECT ID_Archivos, nombre_archivo, fecha_subida, ruta_archivo FROM archivos WHERE ID_Carpeta = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_carpeta);
    $stmt->execute();
    return $stmt->get_result();
}

?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Panel Admin - Simple</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;margin:0;background:#1a2332;color:#eaf6ff;}
.top-bar{background:#22304a;padding:18px 24px 8px 24px;box-shadow:0 2px 8px #0002;}
.folders-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;margin:18px 0;}
.carpeta-card{background:var(--card,#232f47);border-radius:10px;box-shadow:0 2px 8px #0002;padding:18px 18px 10px 18px;transition:box-shadow .2s;}
.carpeta-card:hover{box-shadow:0 4px 16px #0004;}
.folder-link{display:flex;align-items:center;gap:12px;text-decoration:none;color:inherit;}
.folder-icon{font-size:2.1em;}
.folder-name{font-weight:bold;font-size:1.1em;}
.file-item{display:flex;align-items:center;justify-content:space-between;padding:7px 0;border-bottom:1px solid #22304a;}
.file-left{display:flex;align-items:center;gap:10px;}
.file-actions{display:flex;align-items:center;gap:8px;}
.btn{background:#2a3b5c;color:#eaf6ff;border:none;border-radius:5px;padding:6px 14px;cursor:pointer;transition:background .2s;}
.btn:hover{background:#3a4b6c;}
.btn-danger{background:#c0392b;color:#fff;}
.btn-danger:hover{background:#e74c3c;}
.btn-outline{background:transparent;border:1px solid #3a4b6c;color:#eaf6ff;}
.btn-outline:hover{background:#3a4b6c;}
.muted{color:#b0b8c9;font-size:0.97em;}
.archivos{display:none;margin-top:10px;}
.archivos.open{display:block;}
.upload-form input[type="file"]{color:#eaf6ff;}
.no-archivos{color:#b0b8c9;padding:8px 0;}
</style>
</head>
<body>

<div class="top-bar">
    <h1>Panel de Administración</h1>
    <form method="GET" action="panel_admin.php" style="margin-top:10px;">
        <input type="text" name="busqueda" placeholder="Buscar por usuario o carpeta..." value="<?php echo htmlspecialchars($busqueda); ?>" style="padding:6px 10px;border-radius:5px;border:1px solid #3a4b6c;background:#232f47;color:#eaf6ff;">
        <button type="submit" class="btn">Buscar</button>
    </form>
</div>

<div class="folders-grid">
<?php while ($row = $result->fetch_assoc()) { ?>
    <div class="carpeta-card" id="carpeta-<?php echo $row['ID_Carpeta']; ?>">
        <a class="folder-link" href="#" onclick="toggle(<?php echo $row['ID_Carpeta']; ?>);return false;">
            <div class="folder-icon">📂</div>
            <div>
                <div class="folder-name"><?php echo htmlspecialchars($row['nombre_carpeta']); ?></div>
                <div class="muted">Propietario: <?php echo htmlspecialchars($row['nombre']); ?> · <?php echo $row['fecha_creacion']; ?></div>
            </div>
        </a>
        <div style="margin-top:8px;">
            <a class="btn btn-outline" href="#" onclick="toggle(<?php echo $row['ID_Carpeta']; ?>);return false;">Ver archivos</a>
            <a class="btn btn-danger" href="borrar_carpeta.php?id_carpeta=<?php echo $row['ID_Carpeta']; ?>" onclick="return confirm('¿Borrar carpeta y archivos?')">Borrar carpeta</a>
        </div>
        <div class="archivos" id="archivos-<?php echo $row['ID_Carpeta']; ?>">
            <?php
                $archivos = obtenerArchivos($conn, $row['ID_Carpeta']);
                if ($archivos->num_rows > 0) {
                    while ($archivo = $archivos->fetch_assoc()) {
                        $ext = strtolower(pathinfo($archivo['nombre_archivo'], PATHINFO_EXTENSION));
                        $gcode_exts = ['gcode','gco','g','nc'];
            ?>
                        <div class="file-item">
                            <div class="file-left">
                                <div class="folder-icon">📄</div>
                                <span><?php echo htmlspecialchars($archivo['nombre_archivo']); ?> <span class="muted">(<?php echo $archivo['fecha_subida']; ?>)</span></span>
                            </div>
                            <div class="file-actions">
                                <?php if ($ext === 'stl') { ?>
                                    <button type="button" class="btn btn-outline view-stl" data-path="<?php echo $archivo['ruta_archivo']; ?>" data-name="<?php echo htmlspecialchars($archivo['nombre_archivo']); ?>">Ver 3D</button>
                                <?php } elseif (in_array($ext, $gcode_exts)) { ?>
                                    <button type="button" class="btn btn-outline view-gcode" data-path="<?php echo $archivo['ruta_archivo']; ?>" data-name="<?php echo htmlspecialchars($archivo['nombre_archivo']); ?>">Ver</button>
                                <?php } else { ?>
                                    <a class="btn btn-outline" href="<?php echo $archivo['ruta_archivo']; ?>" target="_blank">Ver</a>
                                <?php } ?>
                                <a class="btn" href="<?php echo $archivo['ruta_archivo']; ?>" download>Descargar</a>
                                <a class="btn btn-danger" href="panel_admin.php?borrar_archivo=<?php echo $archivo['ID_Archivos']; ?>" onclick="return confirm('Borrar archivo?')">Borrar</a>
                            </div>
                        </div>
            <?php
                    }
                } else {
            ?>
                    <div class="no-archivos">No hay archivos en esta carpeta.</div>
            <?php
                }
            ?>
            <form class="upload-form" method="POST" enctype="multipart/form-data" style="margin-top:8px;">
                <input type="hidden" name="id_carpeta" value="<?php echo $row['ID_Carpeta']; ?>">
                <input type="hidden" name="id_usuario" value="<?php echo $row['usuario_id']; ?>">
                <input type="file" name="archivo" required>
                <button type="submit" class="btn">Subir Archivo</button>
            </form>
        </div>
    </div>
</div>
<!-- STL preview modal -->
<div id="stl-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); align-items:center; justify-content:center; z-index:3000;">
    <div style="width:90%; height:80vh; max-width:1000px; background:var(--card,#232f47); border-radius:10px; padding:10px; position:relative;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <strong id="stl-title" style="color:var(--secondary,#eaf6ff);"></strong>
            <button id="stl-close" type="button" class="btn btn-outline">Cerrar</button>
        </div>
        <div id="stl-canvas-wrap" style="height:calc(100% - 44px); margin-top:8px; background:transparent;"></div>
    </div>
</div>
<script src="three.min.js"></script>
<script src="webgl_detector.js"></script>
<script src="Projector.js"></script>
<script src="CanvasRenderer.js"></script>
<script src="OrbitControls.js"></script>
<script src="stl_viewer.min.js"></script>
<script>
(function(){
    var modal = document.getElementById('stl-modal');
    var wrap = document.getElementById('stl-canvas-wrap');
    var title = document.getElementById('stl-title');
    var closeBtn = document.getElementById('stl-close');
    var viewer = null;
    function openStl(path, name){
        title.textContent = name;
        modal.style.display = 'flex';
        wrap.innerHTML = '';
        try {
            viewer = new StlViewer(wrap, { width:'100%', height:'100%', bg_color:'transparent', center_models:true });
            viewer.add_model({ id:1, filename: path });
        } catch(e){
            wrap.innerHTML = '<div style="color:#fff; padding:12px;">Error cargando STL: '+e+'</div>';
        }
    }
    function closeStl(){
        modal.style.display = 'none';
        if (viewer && typeof viewer.dispose === 'function') { try{ viewer.dispose(); }catch(e){} }
        viewer = null; wrap.innerHTML = '';
    }
    document.querySelectorAll('.view-stl').forEach(function(b){ b.addEventListener('click', function(){ openStl(b.dataset.path, b.dataset.name); }); });
    closeBtn.addEventListener('click', closeStl);
    modal.addEventListener('click', function(e){ if (e.target === modal) closeStl(); });
})();
</script>

<!-- G-code preview modal -->
<div id="gcode-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); align-items:center; justify-content:center; z-index:3000;">
    <div style="width:90%; max-width:1000px; max-height:90vh; background:var(--card,#232f47); border-radius:10px; padding:12px; position:relative; overflow:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
            <strong id="gcode-title" style="color:var(--secondary,#eaf6ff);"></strong>
            <button id="gcode-close" type="button" class="btn btn-outline">Cerrar</button>
        </div>
        <div id="gcode-body" style="margin-top:8px;">
            <div id="gcode-text-wrap" style="max-height:60vh; overflow:auto; white-space:pre-wrap; background:rgba(0,0,0,0.04); padding:8px; border-radius:6px; font-family:monospace; font-size:13px;"></div>
            <div id="gcode-canvas-wrap" style="margin-top:8px; text-align:center;">
                <canvas id="gcode-canvas" width="800" height="400" style="max-width:100%; border:1px solid rgba(0,0,0,0.06); background:#fff; display:block; margin:6px auto; border-radius:6px;"></canvas>
            </div>
        </div>
    </div>
</div>
<script>
(function(){
    var modal = document.getElementById('gcode-modal');
    var title = document.getElementById('gcode-title');
    var closeBtn = document.getElementById('gcode-close');
    var textWrap = document.getElementById('gcode-text-wrap');
    var canvas = document.getElementById('gcode-canvas');
    var ctx = canvas.getContext('2d');
    function openGcode(path, name){
        title.textContent = name;
        textWrap.textContent = '';
        ctx.clearRect(0,0,canvas.width,canvas.height);
        modal.style.display = 'flex';
        fetch(path).then(function(res){
            if(!res.ok) throw new Error('HTTP '+res.status);
            return res.text();
        }).then(function(text){
            textWrap.textContent = text;
            drawGcodePreview(text);
        }).catch(function(err){
            textWrap.textContent = 'Error cargando archivo: '+err;
        });
    }
    function closeGcode(){
        modal.style.display = 'none';
        textWrap.textContent = '';
        ctx.clearRect(0,0,canvas.width,canvas.height);
    }
    function drawGcodePreview(text){
        try {
            var lines = text.split(/\r?\n/);
            var pts = [];
            var x = 0, y = 0;
            for (var i = 0; i < lines.length; i++){
                var l = lines[i];
                var m = l.match(/^[GM]\d+\s+(.*)/i);
                if(!m) continue;
                var parts = m[1].split(/\s+/);
                var nx = null, ny = null;
                for (var j = 0; j < parts.length; j++){
                    var p = parts[j];
                    var mm = p.match(/^X([\-\d\.]+)/i);
                    if(mm) nx = parseFloat(mm[1]);
                    var mm2 = p.match(/^Y([\-\d\.]+)/i);
                    if(mm2) ny = parseFloat(mm2[1]);
                }
                if(nx !== null) x = nx;
                if(ny !== null) y = ny;
                pts.push([x,y]);
            }
            if(pts.length < 2) {
                ctx.clearRect(0,0,canvas.width,canvas.height);
                ctx.fillStyle = '#333';
                ctx.font = '12px monospace';
                ctx.fillText('No se encontraron movimientos XY en el G-code.', 10,20);
                return;
            }
            var MAX_POINTS = 15000;
            var sampled = pts;
            if (pts.length > MAX_POINTS){
                var step = Math.ceil(pts.length / MAX_POINTS);
                sampled = [];
                for (var k = 0; k < pts.length; k += step) sampled.push(pts[k]);
                var lastPoint = pts[pts.length - 1];
                var sLast = sampled[sampled.length - 1];
                if (!sLast || sLast[0] !== lastPoint[0] || sLast[1] !== lastPoint[1]) sampled.push(lastPoint);
            }
            var minx = sampled[0][0], maxx = sampled[0][0], miny = sampled[0][1], maxy = sampled[0][1];
            for (var ii = 1; ii < sampled.length; ii++){
                var pp = sampled[ii];
                if (pp[0] < minx) minx = pp[0];
                if (pp[0] > maxx) maxx = pp[0];
                if (pp[1] < miny) miny = pp[1];
                if (pp[1] > maxy) maxy = pp[1];
            }
            var pad = 20;
            var w = canvas.width, h = canvas.height;
            var xrange = (maxx - minx) || 1;
            var yrange = (maxy - miny) || 1;
            var scaleX = (w - pad*2) / xrange;
            var scaleY = (h - pad*2) / yrange;
            var scale = Math.min(scaleX, scaleY);
            ctx.clearRect(0,0,w,h);
            ctx.fillStyle = '#fff'; ctx.fillRect(0,0,w,h);
            ctx.strokeStyle = '#eee'; ctx.lineWidth = 1;
            for(var gx=0; gx<w; gx+=40){ ctx.beginPath(); ctx.moveTo(gx,0); ctx.lineTo(gx,h); ctx.stroke(); }
            for(var gy=0; gy<h; gy+=40){ ctx.beginPath(); ctx.moveTo(0,gy); ctx.lineTo(w,gy); ctx.stroke(); }
            ctx.strokeStyle = '#0077cc'; ctx.lineWidth = 2; ctx.beginPath();
            for (var mI = 0; mI < sampled.length; mI++){
                var p = sampled[mI];
                var sx = pad + (p[0]-minx)*scale;
                var sy = h - (pad + (p[1]-miny)*scale);
                if (mI === 0) ctx.moveTo(sx,sy); else ctx.lineTo(sx,sy);
            }
            ctx.stroke();
            var last = sampled[sampled.length-1];
            var lx = pad + (last[0]-minx)*scale; var ly = h - (pad + (last[1]-miny)*scale);
            ctx.fillStyle='#cc0000'; ctx.beginPath(); ctx.arc(lx,ly,4,0,Math.PI*2); ctx.fill();
        } catch (err) {
            ctx.clearRect(0,0,canvas.width,canvas.height);
            var msg = 'Error procesando G-code: ' + (err && err.message ? err.message : err);
            textWrap.textContent = msg;
        }
    }
    document.querySelectorAll('.view-gcode').forEach(function(b){ b.addEventListener('click', function(){ openGcode(b.dataset.path, b.dataset.name); }); });
    closeBtn.addEventListener('click', closeGcode);
    modal.addEventListener('click', function(e){ if (e.target === modal) closeGcode(); });
})();
</script>
               
            <form class="upload-form" method="POST" enctype="multipart/form-data" style="margin-top:8px;">
                <input type="hidden" name="id_carpeta" value="<?php echo $row['ID_Carpeta']; ?>">
                <input type="hidden" name="id_usuario" value="<?php echo $row['usuario_id']; ?>">
                <input type="file" name="archivo" required>
                <button type="submit" class="btn">Subir Archivo</button>
            </form>
        </div>
    </div>
<?php } ?>
</div>

<script>
function toggle(id){
    var el = document.getElementById('archivos-' + id);
    if(!el) return;
    el.classList.toggle('open');
}
</script>

</body>
</html>

