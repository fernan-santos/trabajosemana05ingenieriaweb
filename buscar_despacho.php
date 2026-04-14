<?php
include("conexion.php");
 
$id_despacho = $_GET['despacho'] ?? '';
 
if($id_despacho === ''){
    echo json_encode(['resultado' => [], 'error' => 'Seleccione un despacho.']);
    exit();
}
 
$id_safe = intval($id_despacho);
 
$sql = "SELECT d.id, d.codigo, d.tipo, d.fecha_recepcion, d.remitente,
               dp.nombre AS despacho, d.estado
        FROM documento d
        JOIN despacho dp ON d.id_despacho = dp.id
        WHERE d.id_despacho = $id_safe
        ORDER BY d.id DESC";
 
$res = mysqli_query($conn, $sql);
$datos = [];
while($row = mysqli_fetch_assoc($res)){
    $datos[] = $row;
}
 
$error = count($datos) === 0 ? 'No se encontraron documentos para este despacho.' : '';
 
header('Content-Type: application/json');
echo json_encode(['resultado' => $datos, 'error' => $error]);
?>