<?php
// Include database connection
require_once '../db_connect.php';

// Get database connection
$conn = getDBConnection();

// Check if ID is provided
if (!isset($_POST['id']) || empty($_POST['id'])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Event ID is required"
    ]);
    $conn->close();
    exit();
}

$event_id = intval($_POST['id']);

// Check if event exists
$check_stmt = $conn->prepare("SELECT id FROM events WHERE id = ?");
$check_stmt->bind_param("i", $event_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "error" => "not found"
    ]);
    $check_stmt->close();
    $conn->close();
    exit();
}
$check_stmt->close();

// Prepare delete statement
$stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);

// Execute query
if ($stmt->execute()) {
    echo json_encode([
        "success" => true
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Failed to delete event"
    ]);
}

// Close connections
$stmt->close();
$conn->close();
?>