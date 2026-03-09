<?php
/**
 * Statistics API
 * 
 * Calculates and returns various statistics
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$user_id = $_SESSION['user_id'];

$period = $_GET['period'] ?? 'today';
$trend = $_GET['trend'] ?? null;
$compare = $_GET['compare'] ?? null;

if ($trend) {
    handleTrend($db, $user_id, $trend);
} else if ($compare) {
    handleCompare($db, $user_id, $compare);
} else {
    handlePeriod($db, $user_id, $period);
}

function handlePeriod($db, $user_id, $period) {
    try {
        $dateCondition = getDateCondition($period);
        
        // Get doors count
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM doors WHERE user_id = ? AND $dateCondition");
        $stmt->execute([$user_id]);
        $doors = $stmt->fetch()['count'];
        
        // Get conversations (neutral, interested, follow_up, sale_closed)
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM doors 
            WHERE user_id = ? AND $dateCondition 
            AND result IN ('neutral', 'interested', 'follow_up', 'sale_closed')
        ");
        $stmt->execute([$user_id]);
        $conversations = $stmt->fetch()['count'];
        
        // Get offers (interested, follow_up, sale_closed)
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM doors 
            WHERE user_id = ? AND $dateCondition 
            AND result IN ('interested', 'follow_up', 'sale_closed')
        ");
        $stmt->execute([$user_id]);
        $offers = $stmt->fetch()['count'];
        
        // Get sales
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM doors 
            WHERE user_id = ? AND $dateCondition 
            AND result = 'sale_closed'
        ");
        $stmt->execute([$user_id]);
        $sales = $stmt->fetch()['count'];
        
        // Calculate rates
        $conversation_rate = $doors > 0 ? ($conversations / $doors) * 100 : 0;
        $offer_rate = $conversations > 0 ? ($offers / $conversations) * 100 : 0;
        $close_rate = $offers > 0 ? ($sales / $offers) * 100 : 0;
        
        echo json_encode([
            'period' => $period,
            'doors' => (int)$doors,
            'conversations' => (int)$conversations,
            'offers' => (int)$offers,
            'sales' => (int)$sales,
            'conversation_rate' => round($conversation_rate, 2),
            'offer_rate' => round($offer_rate, 2),
            'close_rate' => round($close_rate, 2),
        ]);
    } catch (PDOException $e) {
        error_log("Statistics error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se vypočítat statistiky']);
    }
}

function handleTrend($db, $user_id, $trend) {
    try {
        $days = 30; // Last 30 days
        
        switch ($trend) {
            case 'doors':
                $stmt = $db->prepare("
                    SELECT DATE(date) as day, COUNT(*) as count
                    FROM doors
                    WHERE user_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                    GROUP BY DATE(date)
                    ORDER BY day ASC
                ");
                $stmt->execute([$user_id, $days]);
                break;
                
            case 'sales':
                $stmt = $db->prepare("
                    SELECT DATE(date) as day, COUNT(*) as count
                    FROM doors
                    WHERE user_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                    AND result = 'sale_closed'
                    GROUP BY DATE(date)
                    ORDER BY day ASC
                ");
                $stmt->execute([$user_id, $days]);
                break;
                
            case 'conversion':
                $stmt = $db->prepare("
                    SELECT DATE(date) as day,
                           COUNT(*) as doors,
                           SUM(CASE WHEN result = 'sale_closed' THEN 1 ELSE 0 END) as sales,
                           CASE 
                               WHEN COUNT(*) > 0 THEN 
                                   (SUM(CASE WHEN result = 'sale_closed' THEN 1 ELSE 0 END) / COUNT(*)) * 100
                               ELSE 0
                           END as conversion_rate
                    FROM doors
                    WHERE user_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                    GROUP BY DATE(date)
                    ORDER BY day ASC
                ");
                $stmt->execute([$user_id, $days]);
                break;
                
            default:
                http_response_code(400);
                echo json_encode(['error' => 'Neplatný typ trendu']);
                return;
        }
        
        $data = $stmt->fetchAll();
        echo json_encode(['trend' => $trend, 'data' => $data]);
    } catch (PDOException $e) {
        error_log("Trend error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se vypočítat trend']);
    }
}

function handleCompare($db, $user_id, $compare) {
    try {
        if ($compare === 'week') {
            // This week vs last week
            $thisWeek = getWeekStats($db, $user_id, 0);
            $lastWeek = getWeekStats($db, $user_id, 1);
            
            // Calculate improvements
            $improvements = [
                'doors' => calculateImprovement($thisWeek['doors'], $lastWeek['doors']),
                'conversations' => calculateImprovement($thisWeek['conversations'], $lastWeek['conversations']),
                'sales' => calculateImprovement($thisWeek['sales'], $lastWeek['sales']),
                'conversation_rate' => calculateImprovement($thisWeek['conversation_rate'], $lastWeek['conversation_rate']),
                'close_rate' => calculateImprovement($thisWeek['close_rate'], $lastWeek['close_rate']),
            ];
            
            echo json_encode([
                'this_week' => $thisWeek,
                'last_week' => $lastWeek,
                'improvements' => $improvements,
            ]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Neplatný typ porovnání']);
        }
    } catch (PDOException $e) {
        error_log("Compare error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Nepodařilo se porovnat statistiky']);
    }
}

function getWeekStats($db, $user_id, $weeksAgo) {
    $startDate = date('Y-m-d', strtotime("-$weeksAgo weeks monday"));
    $endDate = date('Y-m-d', strtotime("-$weeksAgo weeks sunday"));
    
    $stmt = $db->prepare("
        SELECT 
            COUNT(*) as doors,
            SUM(CASE WHEN result IN ('neutral', 'interested', 'follow_up', 'sale_closed') THEN 1 ELSE 0 END) as conversations,
            SUM(CASE WHEN result IN ('interested', 'follow_up', 'sale_closed') THEN 1 ELSE 0 END) as offers,
            SUM(CASE WHEN result = 'sale_closed' THEN 1 ELSE 0 END) as sales
        FROM doors
        WHERE user_id = ? AND date >= ? AND date <= ?
    ");
    $stmt->execute([$user_id, $startDate, $endDate]);
    $row = $stmt->fetch();
    
    $doors = (int)$row['doors'];
    $conversations = (int)$row['conversations'];
    $offers = (int)$row['offers'];
    $sales = (int)$row['sales'];
    
    $conversation_rate = $doors > 0 ? ($conversations / $doors) * 100 : 0;
    $close_rate = $offers > 0 ? ($sales / $offers) * 100 : 0;
    
    return [
        'doors' => $doors,
        'conversations' => $conversations,
        'offers' => $offers,
        'sales' => $sales,
        'conversation_rate' => round($conversation_rate, 2),
        'close_rate' => round($close_rate, 2),
    ];
}

function calculateImprovement($current, $previous) {
    if ($previous == 0) {
        return $current > 0 ? 100 : 0;
    }
    return round((($current - $previous) / $previous) * 100, 2);
}

function getDateCondition($period) {
    switch ($period) {
        case 'today':
            return "date = CURDATE()";
        case 'week':
            return "date >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY) AND date <= CURDATE()";
        case 'month':
            return "DATE_FORMAT(date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
        case 'year':
            return "YEAR(date) = YEAR(CURDATE())";
        default:
            return "date = CURDATE()";
    }
}
