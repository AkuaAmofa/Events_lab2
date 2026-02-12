<?php
// Include database connection
require_once '../db_connect.php';

// Get database connection
$conn = getDBConnection();

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Event ID is required"
    ]);
    $conn->close();
    exit();
}

$event_id = intval($_GET['id']);

// Prepare SQL statement
$stmt = $conn->prepare("SELECT id, event_name, start_time, end_time, location, description, organizer, capacity, status, created_at FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if event exists
if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "error" => "not found"
    ]);
    $stmt->close();
    $conn->close();
    exit();
}

// Fetch event data
$event = $result->fetch_assoc();

// Return JSON response
echo json_encode([
    "success" => true,
    "data" => $event
]);

// Close connections
$stmt->close();
$conn->close();
?>