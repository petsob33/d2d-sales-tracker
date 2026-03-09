<?php
/**
 * Database Configuration and Connection
 * 
 * Copy config.example.php to config.php and update with your database credentials
 */

// Load configuration
if (file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
} else {
    // Default configuration (update these)
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'd2d_sales_tracker');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_CHARSET', 'utf8mb4');
}

/**
 * Get database connection
 * @return PDO
 */
function getDB() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            // Check if constants are defined
            if (!defined('DB_HOST') || !defined('DB_NAME') || !defined('DB_USER')) {
                throw new PDOException('Database configuration not found. Please create config/config.php');
            }
            
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            
            // Return JSON error if headers not sent
            if (!headers_sent()) {
                header('Content-Type: application/json');
                http_response_code(500);
                die(json_encode([
                    'error' => 'Database connection failed',
                    'message' => $e->getMessage(),
                    'hint' => 'Check config/config.php and ensure database is running'
                ]));
            } else {
                die('Database connection failed: ' . $e->getMessage());
            }
        }
    }
    
    return $pdo;
}
