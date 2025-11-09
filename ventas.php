<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST");
header("Content-Type: application/json");

$conn = new mysqli('localhost', 'root', '', 'bdemprendimiento');

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión: ' . $conn->connect_error]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // Solo listar productos para el select
    $sql = "SELECT id, articulo, precio FROM productos";
    $result = $conn->query($sql);

    $productos = [];
    while ($row = $result->fetch_assoc()) {
        $productos[] = [
            'id' => $row['id'],
            'articulo' => $row['articulo'],
            'precio' => $row['precio']
        ];
    }

    echo json_encode(['success' => true, 'productos' => $productos]);
    $conn->close();
    exit;
}

if ($method == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['articulo'], $data['cantidad'], $data['medio_pago'])) {
        echo json_encode(['success' => false, 'error' => 'Datos no válidos o incompletos']);
        exit;
    }

    $articulo = (int)$data['articulo'];
    $cantidad = (int)$data['cantidad'];
    $medio_pago = trim($data['medio_pago']);

    // Obtener precio del producto
    $stmt = $conn->prepare("SELECT precio FROM productos WHERE id = ?");
    $stmt->bind_param("i", $articulo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Producto no encontrado']);
        exit;
    }

    $fila = $result->fetch_assoc();
    $precio = (float)$fila['precio'];
    $total = $precio * $cantidad;
    $stmt->close();

    // Insertar venta en la tabla ventas
    $fecha_venta = date("Y-m-d");
    $stmt = $conn->prepare("INSERT INTO ventas (fecha_venta, medio_pago, total_venta) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $fecha_venta, $medio_pago, $total);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Venta registrada correctamente',
            'data' => [
                'id_venta' => $conn->insert_id,
                'total' => $total,
                'fecha' => $fecha_venta
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error al insertar venta: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

echo json_encode(['success' => false, 'error' => 'Método no permitido']);
?>
