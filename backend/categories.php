<?php
require_once '../connection/auth.php';
requireLogin();
require_once '../connection/conn.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get single category or list of categories
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                http_response_code(404);
                echo json_encode(['error' => 'Category not found']);
                exit();
            }
            
            echo json_encode($result->fetch_assoc());
        } else {
            // Get all categories with product count
            $stmt = $conn->prepare("
                SELECT c.*, COUNT(p.id) as product_count
                FROM categories c
                LEFT JOIN products p ON c.id = p.category_id
                GROUP BY c.id
                ORDER BY c.name
            ");
            $stmt->execute();
            $result = $stmt->get_result();
            $categories = [];
            
            while ($row = $result->fetch_assoc()) {
                $categories[] = $row;
            }
            
            echo json_encode($categories);
        }
        break;
        
    case 'POST':
        // Create new category
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Category name is required']);
            exit();
        }
        
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $data['name'], $data['description'] ?? null);
        
        if ($stmt->execute()) {
            $categoryId = $conn->insert_id;
            http_response_code(201);
            echo json_encode(['id' => $categoryId]);
        } else {
            if ($conn->errno === 1062) {
                http_response_code(409);
                echo json_encode(['error' => 'Category name already exists']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to create category']);
            }
        }
        break;
        
    case 'PUT':
        // Update category
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Category ID is required']);
            exit();
        }
        
        $id = intval($_GET['id']);
        $data = json_decode(file_get_contents('php://input'), true);
        
        // First check if category exists
        $stmt = $conn->prepare("SELECT id FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Category not found']);
            exit();
        }
        
        // Prepare the update
        $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $data['name'], $data['description'] ?? null, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            if ($conn->errno === 1062) {
                http_response_code(409);
                echo json_encode(['error' => 'Category name already exists']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to update category']);
            }
        }
        break;
        
    case 'DELETE':
        // Delete category
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Category ID is required']);
            exit();
        }
        
        $id = intval($_GET['id']);
        
        // First check if category exists
        $stmt = $conn->prepare("SELECT id FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Category not found']);
            exit();
        }
        
        // Delete the category
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete category']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>