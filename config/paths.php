<?php
/**
 * Path Configuration
 * 
 * Base path for the application when deployed in a subdirectory
 */

// Base path - change this if your app is in a subdirectory
define('BASE_PATH', '/sales');

// Helper function to get full URL path
function base_path($path = '') {
    $path = ltrim($path, '/');
    if (empty(BASE_PATH)) {
        return '/' . $path;
    }
    return BASE_PATH . '/' . $path;
}

// Helper function for assets
function asset_path($path) {
    return base_path('assets/' . ltrim($path, '/'));
}
