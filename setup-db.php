<?php
/**
 * Database Setup Script
 * 
 * Run this script to set up the database
 * Usage: php setup-db.php
 */

// Load config directly without HTTP headers
if (file_exists(__DIR__ . '/config/config.php')) {
    require_once __DIR__ . '/config/config.php';
} else {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'd2d_sales_tracker');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_CHARSET', 'utf8mb4');
}

echo "D2D Sales Tracker - Database Setup\n";
echo "===================================\n\n";

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $db = new PDO($dsn, DB_USER, DB_PASS, $options);
    echo "✓ Database connection successful!\n\n";
    
    // Check if tables exist
    $stmt = $db->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "Database already contains " . count($tables) . " table(s).\n";
        echo "Tables found: " . implode(', ', $tables) . "\n\n";
        
        // Check if user exists
        $stmt = $db->query("SELECT COUNT(*) FROM users");
        $userCount = $stmt->fetchColumn();
        
        if ($userCount > 0) {
            echo "✓ Default user already exists.\n";
            echo "  Email: admin@example.com\n";
            echo "  Password: admin123\n\n";
        } else {
            echo "⚠ No users found. Please import the schema.sql file.\n";
        }
    } else {
        echo "⚠ Database is empty. Please import sql/schema.sql file.\n";
        echo "  Run: mysql -u root -p d2d_sales_tracker < sql/schema.sql\n\n";
    }
    
    echo "Setup complete!\n";
    echo "\nYou can now access the application at: http://localhost:8000\n";
    
} catch (PDOException $e) {
    echo "✗ Database connection failed!\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    echo "Please check your database configuration in config/config.php\n";
    echo "Make sure:\n";
    echo "  1. MySQL/MariaDB is running\n";
    echo "  2. Database 'd2d_sales_tracker' exists\n";
    echo "  3. User credentials are correct\n";
    exit(1);
}
