<?php
/**
 * Goals API
 * 
 * Handles CRUD operations for goals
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
    $type = $_GET['type'] ?? null;
    $period = $_GET['period'] ?? null;
    
    try {
        if ($id) {
            $stmt = $db->prepare("SELECT * FROM goals WHERE id = ? AND user_id = ?");
            $stmt->execute([$id, $user_id]);
            $goal = $stmt->fetch();
            
            if ($goal) {
                echo json_encode($goal);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Cíl nenalezen']);
            }
        } else {
            $sql = "SELECT * FROM goals WHERE user_id = ?";
            $params = [$user_id];
            
            if ($type) {
                $sql .= " AND goal_type = ?";
                $params[] = $type;
            }
            
            if ($period) {
                $sql .= " AND period_type = ?";
                $params[] = $period;
            }
            
            $sql .= " ORDER BY period_type, goal_type";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $goals = $stmt->fetchAll();
            echo json_encode($goals);
        }
    } catch (PDOException $e) {
        error_log("Get goals error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se načíst cíle']);
    }
}

function handlePost($db, $user_id) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    if (empty($data['goal_type']) || empty($data['goal_value']) || empty($data['period_type'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Typ cíle, hodnota a typ období jsou povinné']);
        return;
    }
    
    // Validate enums
    $validTypes = ['doors', 'conversations', 'sales', 'revenue'];
    $validPeriods = ['daily', 'weekly', 'monthly'];
    
    if (!in_array($data['goal_type'], $validTypes) || !in_array($data['period_type'], $validPeriods)) {
        http_response_code(400);
        echo json_encode(['error' => 'Neplatný typ cíle nebo období']);
        return;
    }
    
    try {
        // Calculate period_value based on period_type
        $period_value = null;
        if ($data['period_type'] === 'daily') {
            $period_value = date('Y-m-d');
        } else if ($data['period_type'] === 'weekly') {
            $period_value = date('Y-m-d', strtotime('monday this week'));
        } else if ($data['period_type'] === 'monthly') {
            $period_value = date('Y-m-01');
        }
        
        $stmt = $db->prepare("
            INSERT INTO goals (user_id, goal_type, goal_value, period_type, period_value)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $user_id,
            $data['goal_type'],
            $data['goal_value'],
            $data['period_type'],
            $period_value
        ]);
        
        $id = $db->lastInsertId();
        http_response_code(201);
        echo json_encode(['success' => true, 'id' => $id, 'message' => 'Cíl byl úspěšně vytvořen']);
    } catch (PDOException $e) {
        error_log("Create goal error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se vytvořit cíl']);
    }
}

function handlePut($db, $user_id) {
    $id = $_GET['id'] ?? null;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID cíle je povinné']);
        return;
    }
    
    // Verify ownership
    $stmt = $db->prepare("SELECT id FROM goals WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['error' => 'Cíl nenalezen']);
        return;
    }
    
    try {
        $fields = [];
        $values = [];
        
        $allowedFields = ['goal_type', 'goal_value', 'period_type'];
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
        
        // Update period_value if period_type changed
        if (isset($data['period_type'])) {
            $period_value = null;
            if ($data['period_type'] === 'daily') {
                $period_value = date('Y-m-d');
            } else if ($data['period_type'] === 'weekly') {
                $period_value = date('Y-m-d', strtotime('monday this week'));
            } else if ($data['period_type'] === 'monthly') {
                $period_value = date('Y-m-01');
            }
            $fields[] = "period_value = ?";
            $values[] = $period_value;
        }
        
        $values[] = $id;
        $values[] = $user_id;
        
        $sql = "UPDATE goals SET " . implode(', ', $fields) . " WHERE id = ? AND user_id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute($values);
        
        echo json_encode(['success' => true, 'message' => 'Cíl byl úspěšně aktualizován']);
    } catch (PDOException $e) {
        error_log("Update goal error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se aktualizovat cíl']);
    }
}

function handleDelete($db, $user_id) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID cíle je povinné']);
        return;
    }
    
    try {
        // Verify ownership
        $stmt = $db->prepare("SELECT id FROM goals WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'Cíl nenalezen']);
            return;
        }
        
        $stmt = $db->prepare("DELETE FROM goals WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        
        echo json_encode(['success' => true, 'message' => 'Cíl byl úspěšně smazán']);
    } catch (PDOException $e) {
        error_log("Delete goal error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se smazat cíl']);
    }
}
