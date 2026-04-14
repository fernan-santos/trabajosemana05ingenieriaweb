<?php
include("conexion.php");
 
$codigo = $_GET['codigo'] ?? '';
$resultado = null;
$error = '';
 
if($codigo !== ''){
    if(!preg_match("/^DOC[0-9]{3}$/", $codigo)){
        $error = "Formato inválido. Use: DOC001";
    } else {
        $codigo_safe = mysqli_real_escape_string($conn, $codigo);
 
        $sql = "SELECT d.id, d.codigo, d.tipo, d.fecha_recepcion, d.remitente,
                       dp.nombre AS despacho, d.estado
                FROM documento d
                JOIN despacho dp ON d.id_despacho = dp.id
                WHERE d.codigo = '$codigo_safe'";
 
        $res = mysqli_query($conn, $sql);
 
        if(mysqli_num_rows($res) > 0){
            $resultado = mysqli_fetch_assoc($res);
 
            // Historial de seguimiento
            $id = $resultado['id'];
            $seg = mysqli_query($conn, "SELECT estado, fecha_cambio
                                        FROM seguimiento
                                        WHERE id_documento = $id
                                        ORDER BY fecha_cambio ASC");
            $resultado['seguimiento'] = [];
            while($s = mysqli_fetch_assoc($seg)){
                $resultado['seguimiento'][] = $s;
            }
        } else {
            $error = "No se encontró ningún documento con el código '$codigo'.";
        }
    }
}
 
header('Content-Type: application/json');
echo json_encode(['resultado' => $resultado, 'error' => $error]);
?>