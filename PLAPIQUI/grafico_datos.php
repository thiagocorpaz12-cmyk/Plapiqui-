<?php
include 'conexion.php';

$sql = "SELECT sector, GREATEST(SUM(cantidad), 0) AS total FROM impresiones GROUP BY sector";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'sector' => $row['sector'],
        'total' => (int)$row['total']
    ];
}

header('Content-Type: application/json');
echo json_encode($data);
?>
