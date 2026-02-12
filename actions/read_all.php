<?php
// Include database connection
require_once '../db_connect.php';

// Get database connection
$conn = getDBConnection();

// SQL query to fetch all events
$sql = "SELECT id, event_name, start_time, end_time, location, description, organizer, capacity, status, created_at FROM events ORDER BY start_time ASC";
$result = $conn->query($sql);

// Check if query was successful
if ($result === false) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Failed to retrieve events"
    ]);
    $conn->close();
    exit();
}

// Fetch all events
$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

// Return JSON response
echo json_encode([
    "success" => true,
    "data" => $events
]);

// Close connection
$conn->close();
?>