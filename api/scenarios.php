<?php
/**
 * Scenarios API
 * 
 * Handles CRUD operations for scenarios
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

switch ($method) {
    case 'GET':
        handleGet($db);
        break;
        
    case 'POST':
        handlePost($db);
        break;
        
    case 'PUT':
        handlePut($db);
        break;
        
    case 'DELETE':
        handleDelete($db);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Metoda není povolena']);
        break;
}

function handleGet($db) {
    $id = $_GET['id'] ?? null;
    
    try {
        if ($id) {
            $stmt = $db->prepare("SELECT * FROM scenarios WHERE id = ?");
            $stmt->execute([$id]);
            $scenario = $stmt->fetch();
            
            if ($scenario) {
                echo json_encode($scenario);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Scénář nenalezen']);
            }
        } else {
            $stmt = $db->query("SELECT * FROM scenarios ORDER BY name ASC");
            $scenarios = $stmt->fetchAll();
            echo json_encode($scenarios);
        }
    } catch (PDOException $e) {
        error_log("Get scenarios error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se načíst scénáře']);
    }
}

function handlePost($db) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Název scénáře je povinný']);
        return;
    }
    
    try {
        $stmt = $db->prepare("INSERT INTO scenarios (name) VALUES (?)");
        $stmt->execute([trim($data['name'])]);
        
        $id = $db->lastInsertId();
        http_response_code(201);
        echo json_encode(['success' => true, 'id' => $id, 'message' => 'Scénář byl úspěšně vytvořen']);
    } catch (PDOException $e) {
        error_log("Create scenario error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se vytvořit scénář']);
    }
}

function handlePut($db) {
    $id = $_GET['id'] ?? null;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$id || empty($data['name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID a název jsou povinné']);
        return;
    }
    
    try {
        $stmt = $db->prepare("UPDATE scenarios SET name = ? WHERE id = ?");
        $stmt->execute([trim($data['name']), $id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Scénář byl úspěšně aktualizován']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Scénář nenalezen']);
        }
    } catch (PDOException $e) {
        error_log("Update scenario error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se aktualizovat scénář']);
    }
}

function handleDelete($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID je povinné']);
        return;
    }
    
    try {
        $stmt = $db->prepare("DELETE FROM scenarios WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Scénář byl úspěšně smazán']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Scénář nenalezen']);
        }
    } catch (PDOException $e) {
        error_log("Delete scenario error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se smazat scénář']);
    }
}
