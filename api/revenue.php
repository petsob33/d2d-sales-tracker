<?php
/**
 * Revenue API
 * 
 * Calculates revenue estimates
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$user_id = $_SESSION['user_id'];
$period = $_GET['period'] ?? 'today';

try {
    $dateCondition = getDateCondition($period);
    
    // Get total revenue from sales
    $stmt = $db->prepare("
        SELECT COALESCE(SUM(s.commission_value), 0) as revenue,
               COUNT(s.id) as sales_count
        FROM doors d
        LEFT JOIN sales s ON d.id = s.door_id
        WHERE d.user_id = ? AND d.result = 'sale_closed' AND $dateCondition
    ");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch();
    
    echo json_encode([
        'period' => $period,
        'revenue' => (float)$result['revenue'],
        'sales_count' => (int)$result['sales_count'],
    ]);
} catch (PDOException $e) {
    error_log("Revenue error: " . $e->getMessage());
    http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se vypočítat příjmy']);
}

function getDateCondition($period) {
    switch ($period) {
        case 'today':
            return "d.date = CURDATE()";
        case 'week':
            return "d.date >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY) AND d.date <= CURDATE()";
        case 'month':
            return "DATE_FORMAT(d.date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
        case 'year':
            return "YEAR(d.date) = YEAR(CURDATE())";
        case 'lifetime':
            return "1=1";
        default:
            return "d.date = CURDATE()";
    }
}
