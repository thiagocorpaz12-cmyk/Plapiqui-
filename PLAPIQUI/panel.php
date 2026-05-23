
 
<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['ID_Usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['ID_Usuario'];
$carpeta_actual = isset($_GET['carpeta']) ? intval($_GET['carpeta']) : NULL;

// ====================
// ACCIONES
// ====================

// Cerrar sesión
if (isset($_POST['cerrar_sesion'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Crear carpeta
if (isset($_POST['crear_carpeta']) && !empty($_POST['nueva_carpeta'])) {
    $nombre_carpeta = $conn->real_escape_string($_POST['nueva_carpeta']);
    $id_padre = isset($_POST['carpeta']) && $_POST['carpeta'] !== '' ? intval($_POST['carpeta']) : NULL;

    $sql = "INSERT INTO carpetas (ID_Usuario, nombre_carpeta, id_padre) VALUES ($id_usuario, '$nombre_carpeta', ";
    $sql .= $id_padre !== NULL ? "$id_padre" : "NULL";
    $sql .= ")";

    $conn->query($sql);
    header("Location: panel.php" . ($id_padre !== NULL ? "?carpeta=$id_padre" : ""));
    exit();
}

// Subir archivo
if (isset($_POST['subir_archivo']) && isset($_FILES['archivo'])) {
    $id_carpeta = isset($_POST['carpeta']) && $_POST['carpeta'] !== '' ? intval($_POST['carpeta']) : NULL;
    $archivo = $_FILES['archivo'];

    if ($archivo['error'] === 0) {
        $nombre_archivo = $conn->real_escape_string($archivo['name']);
        $ruta = "uploads/" . uniqid() . "_" . basename($archivo['name']);

        if (move_uploaded_file($archivo['tmp_name'], $ruta)) {
            $sql = "INSERT INTO archivos (ID_Usuarios, nombre_archivo, ruta_archivo, ID_Carpeta) VALUES ($id_usuario, '$nombre_archivo', '$ruta', ";
            $sql .= $id_carpeta !== NULL ? "$id_carpeta" : "NULL";
            $sql .= ")";
            $conn->query($sql);
        }
    }

    header("Location: panel.php" . ($id_carpeta !== NULL ? "?carpeta=$id_carpeta" : ""));
    exit();
}

// Eliminar archivo
if (isset($_POST['eliminar_archivo'])) {
    $id_archivo = intval($_POST['eliminar_archivo']);
    $sql = "SELECT ruta_archivo FROM archivos WHERE ID_Archivos=$id_archivo AND ID_Usuarios=$id_usuario";
    $res = $conn->query($sql);
    if ($res->num_rows > 0) {
        $fila = $res->fetch_assoc();
        if (file_exists($fila['ruta_archivo'])) {
            unlink($fila['ruta_archivo']);
        }
        $conn->query("DELETE FROM archivos WHERE ID_Archivos=$id_archivo AND ID_Usuarios=$id_usuario");
    }
    header("Location: panel.php" . ($carpeta_actual !== NULL ? "?carpeta=$carpeta_actual" : ""));
    exit();
}

// ====================
// MOSTRAR CARPETAS
// ====================
$sql_carpetas = "SELECT * FROM carpetas WHERE ID_Usuario=$id_usuario AND id_padre " . ($carpeta_actual !== NULL ? "= $carpeta_actual" : "IS NULL");
$res_carpetas = $conn->query($sql_carpetas);



// ====================
// MOSTRAR ARCHIVOS
// ====================
$sql_archivos = "SELECT * FROM archivos WHERE ID_Usuarios=$id_usuario AND " . ($carpeta_actual !== NULL ? "ID_Carpeta=$carpeta_actual" : "ID_Carpeta IS NULL");
$res_archivos = $conn->query($sql_archivos);

// Build breadcrumb (folder tree) for current folder
$breadcrumb = array();
if ($carpeta_actual !== NULL) {
    $iter = $carpeta_actual;
    while ($iter !== NULL) {
        $q = "SELECT ID_Carpeta, nombre_carpeta, id_padre FROM carpetas WHERE ID_Carpeta=$iter AND ID_Usuario=$id_usuario";
        $r = $conn->query($q);
        if ($r && $r->num_rows > 0) {
            $row = $r->fetch_assoc();
            $breadcrumb[] = array('id' => $row['ID_Carpeta'], 'name' => $row['nombre_carpeta']);
            $iter = $row['id_padre'] !== null && $row['id_padre'] !== '' ? intval($row['id_padre']) : NULL;
        } else {
            break;
        }
    }
    $breadcrumb = array_reverse($breadcrumb);
}
?>

<?php require_once __DIR__ . '/inc/header.php'; ?>


    <div class="top-bar">
        <div>
            <h2>Carpetas</h2>
        
        </div>
        
    </div>

    <!-- Breadcrumb / path -->
    <div style="margin:8px 0; font-size:14px; color:#fff;">
        <span><a href="panel.php" style="color:#fff; text-decoration:none;">Inicio</a></span>
        <?php if (!empty($breadcrumb)): ?>
            <?php foreach($breadcrumb as $idx => $b): ?>
                <span style="margin:0 6px; color:#fff;">/</span>
                <?php if ($idx < count($breadcrumb)-1): ?>
                    <a href="panel.php?carpeta=<?php echo $b['id']; ?>" style="color:#fff; text-decoration:none;"><?php echo htmlspecialchars($b['name']); ?></a>
                <?php else: ?>
                    <strong style="color:#fff;"><?php echo htmlspecialchars($b['name']); ?></strong>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- FORMULARIO CREAR CARPETA -->
    <form method="POST">
        <input type="hidden" name="carpeta" value="<?php echo $carpeta_actual; ?>">
        <input type="text" name="nueva_carpeta" placeholder="Nombre de la carpeta" required>
        <button type="submit" name="crear_carpeta" class="btn">Crear Carpeta</button>
    </form>

    <!-- FORMULARIO SUBIR ARCHIVO -->
    <?php if ($carpeta_actual !== NULL): ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="carpeta" value="<?php echo $carpeta_actual; ?>">
        <input type="file" name="archivo" required>
        <button type="submit" name="subir_archivo" class="btn">Subir Archivo</button>
    </form>
    <?php else: ?>
    <div style="margin:10px 0; color:var(--muted);">Selecciona una carpeta para poder subir archivos.</div>
    <?php endif; ?>

    <hr>

    <h3>Carpetas</h3>
    <div class="folders-grid">
    <?php while ($carpeta = $res_carpetas->fetch_assoc()): ?>
        <div class="carpeta-card">
            <a class="folder-link" href="panel.php?carpeta=<?php echo $carpeta['ID_Carpeta']; ?>">
                <div class="folder-icon">📂</div>
                <div class="folder-name"><?php echo htmlspecialchars($carpeta['nombre_carpeta']); ?>
            </div>
           
           
           
           
           
            </a>
        </div>
    <?php endwhile; ?>
    </div>

    <?php if ($carpeta_actual !== NULL): ?>
    <h3>Archivos</h3>
    <div class="files-list">
    <?php if ($res_archivos->num_rows > 0): ?>
        <?php while ($archivo = $res_archivos->fetch_assoc()): ?>
            <div class="file-item">
                            <div class="file-left">
                                <div class="folder-icon">📄</div>
                                <a href="<?php echo $archivo['ruta_archivo']; ?>" target="_blank"><?php echo htmlspecialchars($archivo['nombre_archivo']); ?></a>
                            </div>
                            <div class="file-actions">
                                <a class="muted" href="<?php echo $archivo['ruta_archivo']; ?>" download>Descargar</a>
                                <?php $ext = strtolower(pathinfo($archivo['nombre_archivo'], PATHINFO_EXTENSION)); ?>
                                <?php 
                                    $img_exts = ['png','jpg','jpeg','gif','bmp','webp'];
                                    $gcode_exts = ['gcode','gco','g','nc'];
                                    $text_exts = ['txt','csv','ini','log','gcode','gco','g','nc'];
                                ?>
                                <?php if (in_array($ext, ['stl'])): ?>
                                    <button type="button" class="btn btn-outline view-stl" data-path="<?php echo $archivo['ruta_archivo']; ?>" data-name="<?php echo htmlspecialchars($archivo['nombre_archivo']); ?>">Ver 3D</button>
                                <?php elseif (in_array($ext, $gcode_exts)): ?>
                                    <button type="button" class="btn btn-outline view-gcode" data-path="<?php echo $archivo['ruta_archivo']; ?>" data-name="<?php echo htmlspecialchars($archivo['nombre_archivo']); ?>">Ver</button>
                                <?php elseif (in_array($ext, $img_exts)): ?>
                                    <button type="button" class="btn btn-outline view-image" data-path="<?php echo $archivo['ruta_archivo']; ?>" data-name="<?php echo htmlspecialchars($archivo['nombre_archivo']); ?>">Ver</button>
                                <?php elseif (in_array($ext, $text_exts)): ?>
                                    <button type="button" class="btn btn-outline view-text" data-path="<?php echo $archivo['ruta_archivo']; ?>" data-name="<?php echo htmlspecialchars($archivo['nombre_archivo']); ?>">Ver</button>
                                <?php elseif ($ext === 'pdf'): ?>
                                    <button type="button" class="btn btn-outline view-pdf" data-path="<?php echo $archivo['ruta_archivo']; ?>" data-name="<?php echo htmlspecialchars($archivo['nombre_archivo']); ?>">Ver PDF</button>
                                <?php elseif ($ext === 'docx'): ?>
                                    <button type="button" class="btn btn-outline view-docx" data-path="<?php echo $archivo['ruta_archivo']; ?>" data-name="<?php echo htmlspecialchars($archivo['nombre_archivo']); ?>">Ver DOCX</button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-outline view-file" data-path="<?php echo $archivo['ruta_archivo']; ?>" data-name="<?php echo htmlspecialchars($archivo['nombre_archivo']); ?>">Ver</button>
                                <?php endif; ?>

                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="eliminar_archivo" value="<?php echo $archivo['ID_Archivos']; ?>">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="no-events">No hay archivos en esta carpeta.</div>
    <?php endif; ?>
    </div>
    <?php endif; ?>
<!-- back link removed as requested -->
</body>
</html>

<!-- STL preview modal -->
<div id="stl-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); align-items:center; justify-content:center; z-index:3000;">
    <div style="width:90%; height:80vh; max-width:1000px; background:var(--card); border-radius:10px; padding:10px; position:relative;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <strong id="stl-title" style="color:var(--secondary);"></strong>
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
            wrap.innerHTML = '<div style="color:#fff; padding:12px;">Error cargando STl: '+e+'</div>';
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

<!-- Generic file preview modal (images, text, gcode) -->
<div id="file-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); align-items:center; justify-content:center; z-index:4000;">
    <div style="width:90%; max-width:1000px; max-height:90vh; background:var(--card); border-radius:10px; padding:12px; position:relative; overflow:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
            <strong id="file-title" style="color:var(--secondary);"></strong>
            <div>
                <button id="file-download" class="btn btn-outline">Descargar</button>
                <button id="file-close" type="button" class="btn btn-outline">Cerrar</button>
            </div>
        </div>

        <div id="file-body" style="margin-top:8px;">
            <!-- content injected here -->
            <div id="file-image-wrap" style="display:none; text-align:center;"></div>
            <div id="file-text-wrap" style="display:none; max-height:60vh; overflow:auto; white-space:pre-wrap; background:rgba(0,0,0,0.04); padding:8px; border-radius:6px; font-family:monospace; font-size:13px;"></div>
            <div id="gcode-canvas-wrap" style="display:none; margin-top:8px; text-align:center;">
                <canvas id="gcode-canvas" width="800" height="400" style="max-width:100%; border:1px solid rgba(0,0,0,0.06); background:#fff; display:block; margin:6px auto; border-radius:6px;"></canvas>
            </div>
            <div id="pdf-wrap" style="display:none; text-align:center; height:70vh;"></div>
            <div id="docx-wrap" style="display:none; text-align:center; height:70vh;"></div>
        </div>
    </div>
</div>

<script>
(function(){
    var fileModal = document.getElementById('file-modal');
    var fileTitle = document.getElementById('file-title');
    var fileBody = document.getElementById('file-body');
    var fileImageWrap = document.getElementById('file-image-wrap');
    var fileTextWrap = document.getElementById('file-text-wrap');
    var gcodeWrap = document.getElementById('gcode-canvas-wrap');
    var gCanvas = document.getElementById('gcode-canvas');
    var gCtx = gCanvas.getContext('2d');
    var fileDownload = document.getElementById('file-download');
    var fileClose = document.getElementById('file-close');

    function openFilePreview(path, name, type){
        fileTitle.textContent = name;
        fileDownload.onclick = function(){ window.open(path, '_blank'); };
        // reset
        fileImageWrap.style.display = 'none'; fileImageWrap.innerHTML='';
        fileTextWrap.style.display = 'none'; fileTextWrap.textContent='';
        gcodeWrap.style.display = 'none';

        if(type === 'image'){
            var img = document.createElement('img'); img.src = path; img.style.maxWidth='100%'; img.style.maxHeight='70vh'; img.alt = name;
            fileImageWrap.appendChild(img); fileImageWrap.style.display = 'block';
        } else {
            // fetch file content (text)
            fetch(path).then(function(res){
                if(!res.ok) throw new Error('HTTP '+res.status);
                return res.text();
            }).then(function(text){
                // if gcode -> parse and draw
                if(type === 'gcode'){
                    fileTextWrap.style.display='block'; fileTextWrap.textContent = text;
                    gcodeWrap.style.display='block'; drawGcodePreview(text);
                } else {
                    fileTextWrap.style.display='block'; fileTextWrap.textContent = text;
                }
            }).catch(function(err){
                fileTextWrap.style.display='block'; fileTextWrap.textContent = 'Error cargando archivo: '+err;
            });
        }

        fileModal.style.display = 'flex';
    }

    function closeFilePreview(){ fileModal.style.display = 'none'; fileImageWrap.innerHTML=''; fileTextWrap.textContent=''; gCtx.clearRect(0,0,gCanvas.width,gCanvas.height); }

    function drawGcodePreview(text){
        try {
            // parse simple G0/G1 XY moves and draw path (iterative, memory-friendly)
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
                gCtx.clearRect(0,0,gCanvas.width,gCanvas.height);
                gCtx.fillStyle = '#333';
                gCtx.font = '12px monospace';
                gCtx.fillText('No se encontraron movimientos XY en el G-code.', 10,20);
                return;
            }

            // Downsample very large point arrays to avoid heavy rendering and performance issues
            var MAX_POINTS = 15000;
            var sampled = pts;
            if (pts.length > MAX_POINTS){
                var step = Math.ceil(pts.length / MAX_POINTS);
                sampled = [];
                for (var k = 0; k < pts.length; k += step) sampled.push(pts[k]);
                // ensure last point included
                var lastPoint = pts[pts.length - 1];
                var sLast = sampled[sampled.length - 1];
                if (!sLast || sLast[0] !== lastPoint[0] || sLast[1] !== lastPoint[1]) sampled.push(lastPoint);
            }

            // compute bounds iteratively (avoid Math.max.apply on large arrays)
            var minx = sampled[0][0], maxx = sampled[0][0], miny = sampled[0][1], maxy = sampled[0][1];
            for (var ii = 1; ii < sampled.length; ii++){
                var pp = sampled[ii];
                if (pp[0] < minx) minx = pp[0];
                if (pp[0] > maxx) maxx = pp[0];
                if (pp[1] < miny) miny = pp[1];
                if (pp[1] > maxy) maxy = pp[1];
            }

            var pad = 20;
            var w = gCanvas.width, h = gCanvas.height;
            var xrange = (maxx - minx) || 1; // avoid zero
            var yrange = (maxy - miny) || 1;
            var scaleX = (w - pad*2) / xrange;
            var scaleY = (h - pad*2) / yrange;
            var scale = Math.min(scaleX, scaleY);

            gCtx.clearRect(0,0,w,h);
            // background grid
            gCtx.fillStyle = '#fff'; gCtx.fillRect(0,0,w,h);
            gCtx.strokeStyle = '#eee'; gCtx.lineWidth = 1;
            for(var gx=0; gx<w; gx+=40){ gCtx.beginPath(); gCtx.moveTo(gx,0); gCtx.lineTo(gx,h); gCtx.stroke(); }
            for(var gy=0; gy<h; gy+=40){ gCtx.beginPath(); gCtx.moveTo(0,gy); gCtx.lineTo(w,gy); gCtx.stroke(); }

            // draw path
            gCtx.strokeStyle = '#0077cc'; gCtx.lineWidth = 2; gCtx.beginPath();
            for (var mI = 0; mI < sampled.length; mI++){
                var p = sampled[mI];
                var sx = pad + (p[0]-minx)*scale;
                var sy = h - (pad + (p[1]-miny)*scale);
                if (mI === 0) gCtx.moveTo(sx,sy); else gCtx.lineTo(sx,sy);
            }
            gCtx.stroke();

            // draw current position (last sampled point)
            var last = sampled[sampled.length-1];
            var lx = pad + (last[0]-minx)*scale; var ly = h - (pad + (last[1]-miny)*scale);
            gCtx.fillStyle='#cc0000'; gCtx.beginPath(); gCtx.arc(lx,ly,4,0,Math.PI*2); gCtx.fill();
        } catch (err) {
            gCtx.clearRect(0,0,gCanvas.width,gCanvas.height);
            var msg = 'Error procesando G-code: ' + (err && err.message ? err.message : err);
            fileTextWrap.style.display='block'; fileTextWrap.textContent = msg;
        }
    }

    // wire buttons
    document.querySelectorAll('.view-image').forEach(function(b){ b.addEventListener('click', function(){ openFilePreview(b.dataset.path, b.dataset.name, 'image'); }); });
    document.querySelectorAll('.view-text').forEach(function(b){ b.addEventListener('click', function(){ openFilePreview(b.dataset.path, b.dataset.name, 'text'); }); });
    document.querySelectorAll('.view-gcode').forEach(function(b){ b.addEventListener('click', function(){ openFilePreview(b.dataset.path, b.dataset.name, 'gcode'); }); });
    document.querySelectorAll('.view-pdf').forEach(function(b){
        b.addEventListener('click', function(){
            fileTitle.textContent = b.dataset.name;
            fileDownload.onclick = function(){ window.open(b.dataset.path, '_blank'); };
            var pdfWrap = document.getElementById('pdf-wrap');
            pdfWrap.innerHTML = '<iframe src="'+b.dataset.path+'" style="width:100%;height:100%;border:none;background:#fff;"></iframe>';
            pdfWrap.style.display = 'block';
            fileImageWrap.style.display = fileTextWrap.style.display = gcodeWrap.style.display = 'none';
            var docxWrap = document.getElementById('docx-wrap');
            docxWrap.style.display = 'none';
            fileModal.style.display = 'flex';
        });
    });
    document.querySelectorAll('.view-docx').forEach(function(b){
        b.addEventListener('click', function(){
            fileTitle.textContent = b.dataset.name;
            fileDownload.onclick = function(){ window.open(b.dataset.path, '_blank'); };
            var docxWrap = document.getElementById('docx-wrap');
            var url = encodeURIComponent(location.origin + '/' + b.dataset.path.replace(/^\//,''));
            // Iframe con fallback
            docxWrap.innerHTML = '<iframe id="docx-iframe" src="https://docs.google.com/gview?url='+url+'&embedded=true" style="width:100%;height:100%;border:none;background:#fff;"></iframe>' +
                '<div id="docx-fallback" style="display:none;padding:20px;text-align:center;color:#fff;">No se pudo previsualizar el archivo DOCX.<br><a href="'+b.dataset.path+'" download>Descargar archivo</a></div>';
            docxWrap.style.display = 'block';
            fileImageWrap.style.display = fileTextWrap.style.display = gcodeWrap.style.display = 'none';
            var pdfWrap = document.getElementById('pdf-wrap');
            pdfWrap.style.display = 'none';
            fileModal.style.display = 'flex';
            // Fallback si Google Docs Viewer no carga
            setTimeout(function(){
                var iframe = document.getElementById('docx-iframe');
                if (!iframe) return;
                // Si no carga en 4s, mostrar fallback
                var loaded = false;
                iframe.onload = function(){ loaded = true; };
                setTimeout(function(){
                    if (!loaded) {
                        iframe.style.display = 'none';
                        var fallback = document.getElementById('docx-fallback');
                        if(fallback) fallback.style.display = 'block';
                    }
                }, 4000);
            }, 100);
        });
    });
    document.querySelectorAll('.view-file').forEach(function(b){ b.addEventListener('click', function(){ openFilePreview(b.dataset.path, b.dataset.name, 'text'); }); });

    fileClose.addEventListener('click', closeFilePreview);
    fileModal.addEventListener('click', function(e){ if(e.target === fileModal) closeFilePreview(); });
})();
</script>
