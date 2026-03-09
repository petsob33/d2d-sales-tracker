<?php
/**
 * Authentication API
 * 
 * Handles login, logout, and authentication status checks
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    // Set session cookie path for subdirectory /sales
    if (function_exists('session_set_cookie_params')) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/sales',
            'domain' => '',
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }
    session_start();
}

// Set headers before any output
header('Content-Type: application/json; charset=utf-8');

// Hardcoded přihlášení - databáze není potřeba
// require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'login':
        handleLogin();
        break;
        
    case 'logout':
        handleLogout();
        break;
        
    case 'check':
        checkAuth();
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Neplatná akce'], JSON_UNESCAPED_UNICODE);
        break;
}

function handleLogin() {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(['error' => 'Email a heslo jsou povinné'], JSON_UNESCAPED_UNICODE);
        return;
    }
    
    // Hardcoded přihlášení - bez databáze
    if ($email === 'admin@example.com' && $password === 'admin123') {
        // Regenerate session ID on login (if possible)
        if (function_exists('session_regenerate_id')) {
            @session_regenerate_id(true);
        }
        
        $_SESSION['user_id'] = 1;
        $_SESSION['email'] = 'admin@example.com';
        $_SESSION['authenticated'] = true;
        $_SESSION['created'] = time();
        
        echo json_encode([
            'success' => true,
            'message' => 'Přihlášení úspěšné',
            'user' => [
                'id' => 1,
                'email' => 'admin@example.com'
            ]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Neplatný email nebo heslo'], JSON_UNESCAPED_UNICODE);
    }
}

function handleLogout() {
    $_SESSION = [];
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    
    echo json_encode(['success' => true, 'message' => 'Odhlášení úspěšné'], JSON_UNESCAPED_UNICODE);
}

function checkAuth() {
    if (isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
        echo json_encode([
            'authenticated' => true,
            'user' => [
                'id' => isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null,
                'email' => isset($_SESSION['email']) ? $_SESSION['email'] : null
            ]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(401);
        echo json_encode(['authenticated' => false], JSON_UNESCAPED_UNICODE);
    }
}
