<?php
include 'conexion.php';

// Borrar impresión por sector
if (isset($_GET['borrar'])) {
    // Se pasa el nombre del sector en la query string
    $sector = $_GET['borrar'];
    $sector_clean = $conn->real_escape_string($sector);
    $conn->query("DELETE FROM impresiones WHERE sector = '$sector_clean'");
    header("Location: grafico_admin.php");
    exit();
}

// Obtener las impresiones agrupadas por sector (incluye totales 0)
$result = $conn->query("SELECT sector, SUM(cantidad) as cantidad, MAX(fecha) as fecha FROM impresiones GROUP BY sector ORDER BY sector");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gráfico de Impresiones por Sector</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        canvas {
            margin: 30px auto;
            display: block;
            max-width: 600px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #007BFF;
            color: white;
        }
        a.borrar {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }
        a.borrar:hover {
            text-decoration: underline;
        }
        form {
            text-align: center;
            margin-top: 30px;
        }
        input, select {
            padding: 8px;
            margin: 5px;
        }
        button {
            padding: 8px 15px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Gráfico de Impresiones por Sector</h2>
    <canvas id="doughnutChart"></canvas>

    <script>
    async function cargarGrafico() {
        const response = await fetch('grafico_datos.php');
        const data = await response.json();

        const sectores = data.map(item => item.sector);
        const totales = data.map(item => item.total);

        const ctx = document.getElementById('doughnutChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: sectores,
                datasets: [{
                    label: 'Cantidad de impresiones',
                    data: totales,
                    backgroundColor: [
                        '#007BFF', '#28A745', '#FFC107', '#DC3545', '#17A2B8', '#6F42C1'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' },
                    title: {
                        display: true,
                        text: 'Distribución de Impresiones por Sector'
                    }
                }
            }
        });
    }

    cargarGrafico();
    </script>

    <form action="registrar_impresion_admin.php" method="POST">
        <h3>Incrementar / Decrementar impresión</h3>
        <select name="sector" required>
            <option value="">Seleccione un sector</option>
            <option value="Catalisis">Catalisis</option>
            <option value="Alimentos">Alimentos</option>
            <option value="Polimeros">Polimeros</option>
            <option value="Particulas">Particulas</option>
            <option value="Reactores">Reactores</option>
            <option value="Sistemas de procesos">Sistema de procesos</option>
            <option value="Tecnologia quimica">Tecnologia quimica</option>
            <option value="Termodinamica">Termodinamica</option>
            <option value="Taller">Taller</option>
            <option value="Lab 3D">Lab 3D</option>
            <option value="Transferencias">Tranferencias</option>
        </select>
        <input type="number" name="cantidad" placeholder="Cantidad" required min="1" step="1">
        <button type="submit" name="operacion" value="incrementar">Incrementar</button>
        <button type="submit" name="operacion" value="restar">Decrementar</button>
    </form>

    <table>
        <tr>
            <th>Sector</th>
            <th>Cantidad Total</th>
            <th>Fecha</th>
            <th>Acción</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['sector']) ?></td>
            <td><?= (int)$row['cantidad'] ?></td>
            <td><?= $row['fecha'] ? date('Y-m-d H:i', strtotime($row['fecha'])) : '-' ?></td>
            <td><a class="borrar" href="?borrar=<?= urlencode($row['sector']) ?>" onclick="return confirm('¿Seguro que querés borrar todas las impresiones del sector <?= htmlspecialchars($row['sector'], ENT_QUOTES) ?>?')">Borrar</a></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
