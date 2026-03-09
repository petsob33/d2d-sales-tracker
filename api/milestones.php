<?php
/**
 * Milestones API
 * 
 * Handles milestone tracking and achievements
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action === 'check') {
    checkMilestones($db, $user_id);
} else {
    handleGet($db, $user_id);
}

function handleGet($db, $user_id) {
    $achieved = $_GET['achieved'] ?? null;
    
    try {
        if ($achieved === 'true') {
            $stmt = $db->query("
                SELECT * FROM milestones 
                WHERE achieved_at IS NOT NULL 
                ORDER BY achieved_at DESC
            ");
        } else {
            $stmt = $db->query("
                SELECT * FROM milestones 
                ORDER BY requirement_value ASC
            ");
        }
        
        $milestones = $stmt->fetchAll();
        
        // Check achievement status for each milestone
        foreach ($milestones as &$milestone) {
            $milestone['is_achieved'] = $milestone['achieved_at'] !== null;
        }
        
        echo json_encode($milestones);
    } catch (PDOException $e) {
        error_log("Get milestones error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se načíst milníky']);
    }
}

function checkMilestones($db, $user_id) {
    try {
        // Get current stats
        $doorsStmt = $db->prepare("SELECT COUNT(*) as count FROM doors WHERE user_id = ?");
        $doorsStmt->execute([$user_id]);
        $doorsCount = $doorsStmt->fetch()['count'];
        
        $salesStmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM doors 
            WHERE user_id = ? AND result = 'sale_closed'
        ");
        $salesStmt->execute([$user_id]);
        $salesCount = $salesStmt->fetch()['count'];
        
        $revenueStmt = $db->prepare("
            SELECT COALESCE(SUM(s.commission_value), 0) as revenue
            FROM doors d
            LEFT JOIN sales s ON d.id = s.door_id
            WHERE d.user_id = ? AND d.result = 'sale_closed'
        ");
        $revenueStmt->execute([$user_id]);
        $revenueAmount = $revenueStmt->fetch()['revenue'];
        
        // Check each milestone
        $stmt = $db->query("SELECT * FROM milestones WHERE achieved_at IS NULL");
        $milestones = $stmt->fetchAll();
        
        $achieved = [];
        
        foreach ($milestones as $milestone) {
            $achieved_flag = false;
            
            switch ($milestone['requirement_type']) {
                case 'doors_count':
                    if ($doorsCount >= $milestone['requirement_value']) {
                        $achieved_flag = true;
                    }
                    break;
                    
                case 'sales_count':
                    if ($salesCount >= $milestone['requirement_value']) {
                        $achieved_flag = true;
                    }
                    break;
                    
                case 'revenue_amount':
                    if ($revenueAmount >= $milestone['requirement_value']) {
                        $achieved_flag = true;
                    }
                    break;
            }
            
            if ($achieved_flag) {
                // Mark as achieved
                $updateStmt = $db->prepare("
                    UPDATE milestones 
                    SET achieved_at = NOW() 
                    WHERE id = ?
                ");
                $updateStmt->execute([$milestone['id']]);
                
                $achieved[] = $milestone;
            }
        }
        
        echo json_encode([
            'success' => true,
            'achieved' => $achieved,
            'message' => count($achieved) > 0 ? 'Nové milníky dosaženy!' : 'Žádné nové milníky'
        ]);
    } catch (PDOException $e) {
        error_log("Check milestones error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se zkontrolovat milníky']);
    }
}
