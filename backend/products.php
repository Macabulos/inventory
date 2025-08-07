<?php
require_once '../connection/auth.php';
requireLogin();
require_once '../connection/conn.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get single product or list of products
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $stmt = $conn->prepare("
                SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ?
            ");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                http_response_code(404);
                echo json_encode(['error' => 'Product not found']);
                exit();
            }
            
            echo json_encode($result->fetch_assoc());
        } else {
            // Get all products
            $stmt = $conn->prepare("
                SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                ORDER BY p.name
            ");
            $stmt->execute();
            $result = $stmt->get_result();
            $products = [];
            
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
            
            echo json_encode($products);
        }
        break;
        
    case 'POST':
        // Create new product
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['name']) || !isset($data['price']) || !isset($data['quantity'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            exit();
        }
        
        $stmt = $conn->prepare("
            INSERT INTO products (name, description, category_id, price, quantity, barcode)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param(
            "ssidis", 
            $data['name'],
            $data['description'] ?? null,
            $data['category_id'] ?? null,
            $data['price'],
            $data['quantity'],
            $data['barcode'] ?? null
        );
        
        if ($stmt->execute()) {
            $productId = $conn->insert_id;
            
            // Log the inventory addition
            logInventoryAction($productId, $_SESSION['user_id'], 'add', $data['quantity'], 0, $data['quantity']);
            
            http_response_code(201);
            echo json_encode(['id' => $productId]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create product']);
        }
        break;
        
    case 'PUT':
        // Update product
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Product ID is required']);
            exit();
        }
        
        $id = intval($_GET['id']);
        $data = json_decode(file_get_contents('php://input'), true);
        
        // First get the current product data
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
            exit();
        }
        
        $oldProduct = $result->fetch_assoc();
        
        // Prepare the update
        $stmt = $conn->prepare("
            UPDATE products 
            SET name = ?, description = ?, category_id = ?, price = ?, quantity = ?, barcode = ?
            WHERE id = ?
        ");
        
        $stmt->bind_param(
            "ssidisi", 
            $data['name'] ?? $oldProduct['name'],
            $data['description'] ?? $oldProduct['description'],
            $data['category_id'] ?? $oldProduct['category_id'],
            $data['price'] ?? $oldProduct['price'],
            $data['quantity'] ?? $oldProduct['quantity'],
            $data['barcode'] ?? $oldProduct['barcode'],
            $id
        );
        
        if ($stmt->execute()) {
            // If quantity changed, log it
            if (isset($data['quantity']) && $data['quantity'] != $oldProduct['quantity']) {
                $change = $data['quantity'] - $oldProduct['quantity'];
                $action = $change > 0 ? 'add' : 'remove';
                logInventoryAction(
                    $id, 
                    $_SESSION['user_id'], 
                    'update', 
                    abs($change), 
                    $oldProduct['quantity'], 
                    $data['quantity']
                );
            }
            
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update product']);
        }
        break;
        
    case 'DELETE':
        // Delete product
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Product ID is required']);
            exit();
        }
        
        $id = intval($_GET['id']);
        
        // First check if product exists
        $stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
            exit();
        }
        
        // Delete the product
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete product']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function logInventoryAction($productId, $userId, $action, $quantityChange, $oldQuantity, $newQuantity) {
    global $conn;
    
    $stmt = $conn->prepare("
        INSERT INTO inventory_logs 
        (product_id, user_id, action, quantity_change, old_quantity, new_quantity)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->bind_param(
        "iisiii",
        $productId,
        $userId,
        $action,
        $quantityChange,
        $oldQuantity,
        $newQuantity
    );
    
    $stmt->execute();
}
?>