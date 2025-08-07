<?php
require_once '../connection/auth.php';
requireLogin();
require_once '../connection/conn.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['product_id']) || !isset($data['action']) || !isset($data['quantity'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit();
}

// Get current product data
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $data['product_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Product not found']);
    exit();
}

$product = $result->fetch_assoc();
$oldQuantity = $product['quantity'];
$newQuantity = $oldQuantity;

switch ($data['action']) {
    case 'add':
        $newQuantity = $oldQuantity + $data['quantity'];
        break;
    case 'remove':
        $newQuantity = $oldQuantity - $data['quantity'];
        if ($newQuantity < 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Cannot remove more than available stock']);
            exit();
        }
        break;
    case 'set':
        $newQuantity = $data['quantity'];
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
        exit();
}

// Update product quantity
$stmt = $conn->prepare("UPDATE products SET quantity = ? WHERE id = ?");
$stmt->bind_param("ii", $newQuantity, $data['product_id']);

if ($stmt->execute()) {
    // Log the inventory action
    $quantityChange = abs($newQuantity - $oldQuantity);
    $action = $newQuantity > $oldQuantity ? 'add' : 'remove';
    
    logInventoryAction(
        $data['product_id'],
        $_SESSION['user_id'],
        $action,
        $quantityChange,
        $oldQuantity,
        $newQuantity,
        $data['notes'] ?? null
    );
    
    echo json_encode(['success' => true, 'new_quantity' => $newQuantity]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to update stock']);
}

function logInventoryAction($productId, $userId, $action, $quantityChange, $oldQuantity, $newQuantity, $notes = null) {
    global $conn;
    
    $stmt = $conn->prepare("
        INSERT INTO inventory_logs 
        (product_id, user_id, action, quantity_change, old_quantity, new_quantity, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->bind_param(
        "iisiiis",
        $productId,
        $userId,
        $action,
        $quantityChange,
        $oldQuantity,
        $newQuantity,
        $notes
    );
    
    $stmt->execute();
}
?>
