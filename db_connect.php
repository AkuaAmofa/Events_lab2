<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'akua.amofa');
define('DB_PASS', 'newsql@pass');
define('DB_NAME', 'mobileapps_2026B_akua_amofa');

// Create database connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "error" => "Database connection failed"
        ]);
        exit();
    }
    
    return $conn;
}

// Set JSON header for all responses
header('Content-Type: application/json');
?>