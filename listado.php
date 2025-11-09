<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST");

// Conexión a la base que creamos
$conn = new mysqli('localhost', 'root', '', 'bdemprendimiento');

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión a la base de datos: ' . $conn->connect_error]);
    exit;
}

// Si es GET → Listar productos
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM productos";
    $result = $conn->query($sql);

    if ($result === false) {
        echo json_encode(['success' => false, 'error' => 'Error en la consulta SQL: ' . $conn->error]);
    } else {
        $productos = [];
        while ($fila = $result->fetch_assoc()) {
            $productos[] = $fila;
        }
        echo json_encode(['success' => true, 'productos' => $productos]);
    }
    $conn->close();
    exit;
}

// Si es POST → recibir datos (por ahora opcional)
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'No se recibieron datos']);
    exit;
}

?>
