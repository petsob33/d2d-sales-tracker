<?php
/**
 * Doors API
 * 
 * Handles CRUD operations for door records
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
    $id = $_GET['id'] ?? null;
    $date = $_GET['date'] ?? null;
    $recent = $_GET['recent'] ?? null;
    
    try {
        if ($id) {
            // Get single door record
            $stmt = $db->prepare("
                SELECT d.*, s.name as scenario_name, o.name as objection_name
                FROM doors d
                LEFT JOIN scenarios s ON d.scenario_id = s.id
                LEFT JOIN objections o ON d.objection_id = o.id
                WHERE d.id = ? AND d.user_id = ?
            ");
            $stmt->execute([$id, $user_id]);
            $door = $stmt->fetch();
            
            if ($door) {
                echo json_encode($door);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Záznam návštěvy nenalezen']);
            }
        } else if ($date) {
            // Get doors for specific date
            $stmt = $db->prepare("
                SELECT d.*, s.name as scenario_name, o.name as objection_name
                FROM doors d
                LEFT JOIN scenarios s ON d.scenario_id = s.id
                LEFT JOIN objections o ON d.objection_id = o.id
                WHERE d.user_id = ? AND d.date = ?
                ORDER BY d.time DESC
            ");
            $stmt->execute([$user_id, $date]);
            $doors = $stmt->fetchAll();
            echo json_encode($doors);
        } else if ($recent) {
            // Get recent N doors
            $limit = (int)$recent;
            $limit = max(1, min(100, $limit)); // Limit between 1 and 100
            $stmt = $db->prepare("
                SELECT d.*, s.name as scenario_name, o.name as objection_name
                FROM doors d
                LEFT JOIN scenarios s ON d.scenario_id = s.id
                LEFT JOIN objections o ON d.objection_id = o.id
                WHERE d.user_id = ?
                ORDER BY d.date DESC, d.time DESC
                LIMIT ?
            ");
            $stmt->execute([$user_id, $limit]);
            $doors = $stmt->fetchAll();
            echo json_encode($doors);
        } else {
            // Get all doors (with pagination in future)
            $stmt = $db->prepare("
                SELECT d.*, s.name as scenario_name, o.name as objection_name
                FROM doors d
                LEFT JOIN scenarios s ON d.scenario_id = s.id
                LEFT JOIN objections o ON d.objection_id = o.id
                WHERE d.user_id = ?
                ORDER BY d.date DESC, d.time DESC
                LIMIT 100
            ");
            $stmt->execute([$user_id]);
            $doors = $stmt->fetchAll();
            echo json_encode($doors);
        }
    } catch (PDOException $e) {
        error_log("Get doors error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se načíst návštěvy']);
    }
}

function handlePost($db, $user_id) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    if (empty($data['date']) || empty($data['time']) || empty($data['result'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Datum, čas a výsledek jsou povinné']);
        return;
    }
    
    // Validate result enum
    $validResults = ['no_answer', 'not_interested', 'busy', 'aggressive', 'neutral', 'interested', 'follow_up', 'sale_closed'];
    if (!in_array($data['result'], $validResults)) {
        http_response_code(400);
        echo json_encode(['error' => 'Neplatná hodnota výsledku']);
        return;
    }
    
    try {
        $stmt = $db->prepare("
            INSERT INTO doors (user_id, date, time, door_number, location, building_name, result, scenario_id, objection_id, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $user_id,
            $data['date'],
            $data['time'],
            $data['door_number'] ?? null,
            $data['location'] ?? null,
            $data['building_name'] ?? null,
            $data['result'],
            $data['scenario_id'] ?? null,
            $data['objection_id'] ?? null,
            $data['notes'] ?? null
        ]);
        
        $door_id = $db->lastInsertId();
        
        // If result is sale_closed, create a sale record
        if ($data['result'] === 'sale_closed') {
            $commission = $data['commission_value'] ?? 0;
            $product_type = $data['product_type'] ?? null;
            
            $saleStmt = $db->prepare("
                INSERT INTO sales (door_id, product_type, commission_value)
                VALUES (?, ?, ?)
            ");
            $saleStmt->execute([$door_id, $product_type, $commission]);
        }
        
        // Check milestones (async, don't block response)
        // Milestones will be checked when user visits milestones page or manually triggers check
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'id' => $door_id,
            'message' => 'Záznam návštěvy byl úspěšně vytvořen'
        ]);
    } catch (PDOException $e) {
        error_log("Create door error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se vytvořit záznam návštěvy']);
    }
}

function handlePut($db, $user_id) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID návštěvy je povinné']);
        return;
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Verify ownership
    $stmt = $db->prepare("SELECT id FROM doors WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['error' => 'Záznam návštěvy nenalezen']);
        return;
    }
    
    try {
        $fields = [];
        $values = [];
        
        $allowedFields = ['date', 'time', 'door_number', 'location', 'building_name', 'result', 'scenario_id', 'objection_id', 'notes'];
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
        $values[] = $user_id;
        
        $sql = "UPDATE doors SET " . implode(', ', $fields) . " WHERE id = ? AND user_id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute($values);
        
        echo json_encode(['success' => true, 'message' => 'Záznam návštěvy byl úspěšně aktualizován']);
    } catch (PDOException $e) {
        error_log("Update door error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se aktualizovat záznam návštěvy']);
    }
}

function handleDelete($db, $user_id) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID návštěvy je povinné']);
        return;
    }
    
    try {
        // Verify ownership
        $stmt = $db->prepare("SELECT id FROM doors WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'Záznam návštěvy nenalezen']);
            return;
        }
        
        // Delete door (sales will be deleted via CASCADE)
        $stmt = $db->prepare("DELETE FROM doors WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        
        echo json_encode(['success' => true, 'message' => 'Záznam návštěvy byl úspěšně smazán']);
    } catch (PDOException $e) {
        error_log("Delete door error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se smazat záznam návštěvy']);
    }
}

function checkMilestones($db, $user_id) {
    // This will be implemented in milestones.php
    // Called here to trigger milestone checks when doors/sales are created
}
