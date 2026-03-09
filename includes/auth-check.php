<?php
/**
 * Session Initialization
 * 
 * Authentication removed - all pages are public
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default user ID for compatibility (if needed by other code)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}
