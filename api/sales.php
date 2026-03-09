<?php
/**
 * Sales API
 * 
 * Handles sales record operations
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();
$user_id = $_SESSION['user_id'];

switch ($method) {
    case 'GET':
        handleGet($db, $user_id);
        break;
        
    case 'POST':
        handlePost($db, $user_id);
        break;
        
    case 'PUT':
        handlePut($db, $user_id);
        break;
        
    case 'DELETE':
        handleDelete($db, $user_id);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Metoda není povolena']);
        break;
}

function handleGet($db, $user_id) {
    $door_id = $_GET['door_id'] ?? null;
    
    try {
        if ($door_id) {
            // Get sale for specific door
            $stmt = $db->prepare("
                SELECT s.*, d.date, d.time
                FROM sales s
                JOIN doors d ON s.door_id = d.id
                WHERE s.door_id = ? AND d.user_id = ?
            ");
            $stmt->execute([$door_id, $user_id]);
            $sale = $stmt->fetch();
            
            if ($sale) {
                echo json_encode($sale);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Prodej nenalezen']);
            }
        } else {
            // Get all sales
            $stmt = $db->prepare("
                SELECT s.*, d.date, d.time, d.door_number
                FROM sales s
                JOIN doors d ON s.door_id = d.id
                WHERE d.user_id = ?
                ORDER BY d.date DESC, d.time DESC
                LIMIT 100
            ");
            $stmt->execute([$user_id]);
            $sales = $stmt->fetchAll();
            echo json_encode($sales);
        }
    } catch (PDOException $e) {
        error_log("Get sales error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se načíst prodeje']);
    }
}

function handlePost($db, $user_id) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['door_id']) || !isset($data['commission_value'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID návštěvy a hodnota provize jsou povinné']);
        return;
    }
    
    // Verify door ownership
    $stmt = $db->prepare("SELECT id FROM doors WHERE id = ? AND user_id = ?");
    $stmt->execute([$data['door_id'], $user_id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['error' => 'Návštěva nenalezena']);
        return;
    }
    
    try {
        $stmt = $db->prepare("
            INSERT INTO sales (door_id, product_type, commission_value)
            VALUES (?, ?, ?)
        ");
        
        $stmt->execute([
            $data['door_id'],
            $data['product_type'] ?? null,
            $data['commission_value']
        ]);
        
        $id = $db->lastInsertId();
        http_response_code(201);
        echo json_encode(['success' => true, 'id' => $id, 'message' => 'Prodej byl úspěšně zaznamenán']);
    } catch (PDOException $e) {
        error_log("Create sale error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se zaznamenat prodej']);
    }
}

function handlePut($db, $user_id) {
    $id = $_GET['id'] ?? null;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID prodeje je povinné']);
        return;
    }
    
    // Verify ownership
    $stmt = $db->prepare("
        SELECT s.id FROM sales s
        JOIN doors d ON s.door_id = d.id
        WHERE s.id = ? AND d.user_id = ?
    ");
    $stmt->execute([$id, $user_id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['error' => 'Prodej nenalezen']);
        return;
    }
    
    try {
        $fields = [];
        $values = [];
        
        $allowedFields = ['product_type', 'commission_value'];
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        
        if (empty($fields)) {
            http_response_code(400);
            echo json_encode(['error' => 'Žádná pole k aktualizaci']);
            return;
        }
        
        $values[] = $id;
        
        $sql = "UPDATE sales SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute($values);
        
        echo json_encode(['success' => true, 'message' => 'Prodej byl úspěšně aktualizován']);
    } catch (PDOException $e) {
        error_log("Update sale error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se aktualizovat prodej']);
    }
}

function handleDelete($db, $user_id) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID prodeje je povinné']);
        return;
    }
    
    try {
        // Verify ownership
        $stmt = $db->prepare("
            SELECT s.id FROM sales s
            JOIN doors d ON s.door_id = d.id
            WHERE s.id = ? AND d.user_id = ?
        ");
        $stmt->execute([$id, $user_id]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'Prodej nenalezen']);
            return;
        }
        
        $stmt = $db->prepare("DELETE FROM sales WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode(['success' => true, 'message' => 'Prodej byl úspěšně smazán']);
    } catch (PDOException $e) {
        error_log("Delete sale error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se smazat prodej']);
    }
}
