<?php
/**
 * Objections API
 * 
 * Handles CRUD operations for objections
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

function handleGet($db, $user_id) {
    $id = $_GET['id'] ?? null;
    $stats = $_GET['stats'] ?? false;
    
    try {
        if ($id) {
            $stmt = $db->prepare("SELECT * FROM objections WHERE id = ?");
            $stmt->execute([$id]);
            $objection = $stmt->fetch();
            
            if ($objection) {
                if ($stats) {
                    // Get statistics for this objection
                    $statsStmt = $db->prepare("
                        SELECT COUNT(*) as count, 
                               DATE_FORMAT(date, '%Y-%m') as month
                        FROM doors
                        WHERE objection_id = ? AND user_id = ?
                        GROUP BY DATE_FORMAT(date, '%Y-%m')
                        ORDER BY month DESC
                        LIMIT 12
                    ");
                    $statsStmt->execute([$id, $user_id]);
                    $objection['statistics'] = $statsStmt->fetchAll();
                }
                echo json_encode($objection);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Námitka nenalezena']);
            }
        } else {
            $stmt = $db->query("SELECT * FROM objections ORDER BY name ASC");
            $objections = $stmt->fetchAll();
            
            if ($stats) {
                // Add statistics for each objection
                foreach ($objections as &$objection) {
                    $statsStmt = $db->prepare("
                        SELECT COUNT(*) as count
                        FROM doors
                        WHERE objection_id = ? AND user_id = ?
                    ");
                    $statsStmt->execute([$objection['id'], $user_id]);
                    $result = $statsStmt->fetch();
                    $objection['count'] = $result['count'] ?? 0;
                }
            }
            
            echo json_encode($objections);
        }
    } catch (PDOException $e) {
        error_log("Get objections error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se načíst námitky']);
    }
}

function handlePost($db) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Název námitky je povinný']);
        return;
    }
    
    try {
        $stmt = $db->prepare("INSERT INTO objections (name) VALUES (?)");
        $stmt->execute([trim($data['name'])]);
        
        $id = $db->lastInsertId();
        http_response_code(201);
        echo json_encode(['success' => true, 'id' => $id, 'message' => 'Námitka byla úspěšně vytvořena']);
    } catch (PDOException $e) {
        error_log("Create objection error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se vytvořit námitku']);
    }
}

function handlePut($db) {
    $id = $_GET['id'] ?? null;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$id || empty($data['name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID and name are required']);
        return;
    }
    
    try {
        $stmt = $db->prepare("UPDATE objections SET name = ? WHERE id = ?");
        $stmt->execute([trim($data['name']), $id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Námitka byla úspěšně aktualizována']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Námitka nenalezena']);
        }
    } catch (PDOException $e) {
        error_log("Update objection error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se aktualizovat námitku']);
    }
}

function handleDelete($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID is required']);
        return;
    }
    
    try {
        $stmt = $db->prepare("DELETE FROM objections WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Námitka byla úspěšně smazána']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Námitka nenalezena']);
        }
    } catch (PDOException $e) {
        error_log("Delete objection error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se smazat námitku']);
    }
}
