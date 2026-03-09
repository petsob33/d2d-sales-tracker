<?php
/**
 * Fix admin password hash
 */

require_once __DIR__ . '/config/database.php';

try {
    $db = getDB();
    
    // Generate new password hash for admin123
    $newHash = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Update the password
    $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE email = 'admin@example.com'");
    $stmt->execute([$newHash]);
    
    if ($stmt->rowCount() > 0) {
        echo "✓ Password hash updated successfully!\n";
        echo "Email: admin@example.com\n";
        echo "Password: admin123\n";
        echo "New hash: $newHash\n";
        
        // Verify it works
        $stmt = $db->prepare("SELECT password_hash FROM users WHERE email = 'admin@example.com'");
        $stmt->execute();
        $user = $stmt->fetch();
        
        if (password_verify('admin123', $user['password_hash'])) {
            echo "✓ Password verification successful!\n";
        } else {
            echo "✗ Password verification failed!\n";
        }
    } else {
        echo "✗ No user found to update\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
