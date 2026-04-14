<?php
include("conexion.php");
 
$estado = $_GET['estado'] ?? '';
$estados_validos = [
    'Pendiente de entrega',
    'Cargo de envio',
    'Cargo devuelto entregado',
    'No recepcionado'
];
 
if($estado === '' || !in_array($estado, $estados_validos)){
    echo json_encode(['resultado' => [], 'error' => 'Seleccione un estado válido.']);
    exit();
}
 
$estado_safe = mysqli_real_escape_string($conn, $estado);
 
$sql = "SELECT d.id, d.codigo, d.tipo, d.fecha_recepcion, d.remitente,
               dp.nombre AS despacho, d.estado
        FROM documento d
        JOIN despacho dp ON d.id_despacho = dp.id
        WHERE d.estado = '$estado_safe'
        ORDER BY d.id DESC";
 
$res = mysqli_query($conn, $sql);
$datos = [];
while($row = mysqli_fetch_assoc($res)){
    $datos[] = $row;
}
 
$error = count($datos) === 0 ? "No hay documentos con estado \"$estado\"." : '';
 
header('Content-Type: application/json');
echo json_encode(['resultado' => $datos, 'error' => $error]);
?>