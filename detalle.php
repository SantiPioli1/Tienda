<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

// Conexión
$conexion = mysqli_connect("localhost", "root", "", "bdemprendimiento");

if (!$conexion) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión: ' . mysqli_connect_error()]);
    exit;
}

// Consulta para obtener todas las ventas y sus detalles (si existen)
$sql = "SELECT 
            v.id AS id_venta, 
            v.fecha_venta, 
            p.articulo, 
            d.precio_unitario, 
            d.cantidad, 
            v.medio_pago, 
            v.total_venta
        FROM ventas v
        LEFT JOIN detalle d ON v.id = d.id_venta
        LEFT JOIN productos p ON p.id = d.id_producto
        ORDER BY v.id DESC"; // opcional: mostrar primero las ventas más recientes

$result = mysqli_query($conexion, $sql);

if ($result) {
    $pedidos = [];
    while ($fila = mysqli_fetch_assoc($result)) {
        // Si no hay detalle, llenar con valores por defecto
        if (!$fila['articulo']) $fila['articulo'] = "Sin detalle";
        if (!$fila['precio_unitario']) $fila['precio_unitario'] = 0;
        if (!$fila['cantidad']) $fila['cantidad'] = 0;

        $pedidos[] = $fila;
    }
    echo json_encode(['success' => true, 'pedidos' => $pedidos]);
} else {
    echo json_encode(['success' => false, 'error' => 'Error en la consulta: ' . mysqli_error($conexion)]);
}

mysqli_close($conexion);
?>
