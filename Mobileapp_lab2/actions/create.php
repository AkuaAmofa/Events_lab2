<?php
// Include database connection
require_once '../db_connect.php';

// Get database connection
$conn = getDBConnection();

// Check if required fields are provided
$required_fields = ['event_name', 'start_time', 'end_time', 'location'];
$missing_fields = [];

foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Missing required fields: " . implode(', ', $missing_fields)
    ]);
    $conn->close();
    exit();
}

// Get POST data
$event_name = $_POST['event_name'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$location = $_POST['location'];
$description = isset($_POST['description']) ? $_POST['description'] : null;
$organizer = isset($_POST['organizer']) ? $_POST['organizer'] : null;
$capacity = isset($_POST['capacity']) ? intval($_POST['capacity']) : 0;
$status = isset($_POST['status']) ? $_POST['status'] : 'upcoming';

// Validate status
$valid_statuses = ['upcoming', 'ongoing', 'completed', 'cancelled'];
if (!in_array($status, $valid_statuses)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Invalid status. Must be one of: " . implode(', ', $valid_statuses)
    ]);
    $conn->close();
    exit();
}

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO events (event_name, start_time, end_time, location, description, organizer, capacity, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssis", $event_name, $start_time, $end_time, $location, $description, $organizer, $capacity, $status);

// Execute query
if ($stmt->execute()) {
    $new_id = $conn->insert_id;
    http_response_code(201);
    echo json_encode([
        "success" => true,
        "data" => ["id" => $new_id]
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Failed to create event"
    ]);
}

// Close connections
$stmt->close();
$conn->close();
?>