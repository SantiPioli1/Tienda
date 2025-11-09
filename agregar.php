<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");

// Conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'bdemprendimiento');

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión: ' . $conn->connect_error]);
    exit;
}

// Recibir datos JSON
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['codigo'], $data['articulo'], $data['precio'], $data['cantidad'])) {
    echo json_encode(['success' => false, 'error' => 'Datos no válidos']);
    exit;
}

// Asignar y escapar variables para seguridad
$codigo   = $conn->real_escape_string($data['codigo']);
$articulo = $conn->real_escape_string($data['articulo']);
$precio   = $conn->real_escape_string($data['precio']);
$cantidad = $conn->real_escape_string($data['cantidad']);

// Validar campos vacíos
if (empty($codigo) || empty($articulo) || empty($precio) || empty($cantidad)) {
    echo json_encode(['success' => false, 'error' => 'Campos incompletos']);
    exit;
}

// Insertar en la tabla productos
$sql = "INSERT INTO productos (codigo, articulo, precio, cantidad) 
        VALUES ('$codigo', '$articulo', '$precio', '$cantidad')";

if ($conn->query($sql)) {
    echo json_encode(['success' => true]);
} else {
    // Devolver siempre error definido
    echo json_encode(['success' => false, 'error' => $conn->error ?: 'Error desconocido']);
}

$conn->close();
?>
