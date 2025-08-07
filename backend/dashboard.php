<?php
require_once '../auth.php';
requireLogin();
require_once '../config.php';

header('Content-Type: application/json');

$response = [
    'total_products' => 0,
    'total_categories' => 0,
    'low_stock' => 0,
    'total_value' => 0,
    'recent_activity' => []
];

// Get total products
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM products");
$stmt->execute();
$result = $stmt->get_result();
$response['total_products'] = $result->fetch_assoc()['total'];

// Get total categories
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM categories");
$stmt->execute();
$result = $stmt->get_result();
$response['total_categories'] = $result->fetch_assoc()['total'];

// Get low stock (quantity < 5)
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM products WHERE quantity < 5");
$stmt->execute();
$result = $stmt->get_result();
$response['low_stock'] = $result->fetch_assoc()['total'];

// Get total inventory value
$stmt = $conn->prepare("SELECT SUM(price * quantity) as total FROM products");
$stmt->execute();
$result = $stmt->get_result();
$response['total_value'] = (float)$result->fetch_assoc()['total'] ?? 0;

// Get recent activity
$stmt = $conn->prepare("
    SELECT il.action, p.name, il.quantity_change, il.created_at, u.name as user_name
    FROM inventory_logs il
    JOIN products p ON il.product_id = p.id
    JOIN users u ON il.user_id = u.id
    ORDER BY il.created_at DESC
    LIMIT 5
");
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $description = '';
    if ($row['action'] === 'add') {
        $description = "{$row['user_name']} added {$row['quantity_change']} units of {$row['name']}";
    } elseif ($row['action'] === 'remove') {
        $description = "{$row['user_name']} removed {$row['quantity_change']} units of {$row['name']}";
    } else {
        $description = "{$row['user_name']} updated {$row['name']}";
    }
    
    $response['recent_activity'][] = [
        'action' => $row['action'],
        'description' => $description,
        'created_at' => $row['created_at']
    ];
}

echo json_encode($response);
?>