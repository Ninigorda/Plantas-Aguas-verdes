<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

$action = $_GET['action'] ?? '';

if ($action === 'list') {
    try {
        $includeOutOfStock = isset($_GET['include_out_of_stock']) && $_GET['include_out_of_stock'] === 'true';
        
        if ($includeOutOfStock) {
            $stmt = $pdo->query("SELECT * FROM products ORDER BY name ASC");
        } else {
            $stmt = $pdo->query("SELECT * FROM products WHERE stock_available = 1 ORDER BY name ASC");
        }
        
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'products' => $products
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error al cargar productos: ' . $e->getMessage()
        ]);
    }
    exit;
}

if ($action === 'get') {
    $id = $_GET['id'] ?? 0;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            echo json_encode([
                'success' => true,
                'product' => $product
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Producto no encontrado'
            ]);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
    exit;
}

if ($action === 'create') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $name = trim($data['name'] ?? '');
    $price = floatval($data['price'] ?? 0);
    $category = trim($data['category'] ?? '');
    $image = trim($data['image'] ?? '🌱');
    $description = trim($data['description'] ?? '');
    $stock_available = isset($data['stock_available']) && $data['stock_available'] ? 1 : 0;
    
    if (empty($name) || $price <= 0 || empty($category)) {
        echo json_encode([
            'success' => false,
            'message' => 'Datos incompletos'
        ]);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO products (name, price, category, image, description, stock_available) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $category, $image, $description, $stock_available]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Producto creado exitosamente',
            'product_id' => $pdo->lastInsertId()
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error al crear producto: ' . $e->getMessage()
        ]);
    }
    exit;
}

if ($action === 'update') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $id = intval($data['id'] ?? 0);
    $name = trim($data['name'] ?? '');
    $price = floatval($data['price'] ?? 0);
    $category = trim($data['category'] ?? '');
    $image = trim($data['image'] ?? '🌱');
    $description = trim($data['description'] ?? '');
    $stock_available = isset($data['stock_available']) && $data['stock_available'] ? 1 : 0;
    
    if ($id <= 0 || empty($name) || $price <= 0 || empty($category)) {
        echo json_encode([
            'success' => false,
            'message' => 'Datos incompletos'
        ]);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, category = ?, image = ?, description = ?, stock_available = ? WHERE id = ?");
        $stmt->execute([$name, $price, $category, $image, $description, $stock_available, $id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Producto actualizado exitosamente'
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error al actualizar producto: ' . $e->getMessage()
        ]);
    }
    exit;
}

if ($action === 'delete') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'ID inválido'
        ]);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Producto eliminado exitosamente'
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error al eliminar producto: ' . $e->getMessage()
        ]);
    }
    exit;
}

if ($action === 'toggle_stock') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'ID inválido'
        ]);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE products SET stock_available = NOT stock_available WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Stock actualizado'
        ]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error al actualizar stock: ' . $e->getMessage()
        ]);
    }
    exit;
}

echo json_encode([
    'success' => false,
    'message' => 'Acción no válida'
]);
?>