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

// Build dynamic update query based on provided fields
$update_fields = [];
$params = [];
$types = "";

if (isset($_POST['event_name']) && !empty($_POST['event_name'])) {
    $update_fields[] = "event_name = ?";
    $params[] = $_POST['event_name'];
    $types .= "s";
}

if (isset($_POST['start_time']) && !empty($_POST['start_time'])) {
    $update_fields[] = "start_time = ?";
    $params[] = $_POST['start_time'];
    $types .= "s";
}

if (isset($_POST['end_time']) && !empty($_POST['end_time'])) {
    $update_fields[] = "end_time = ?";
    $params[] = $_POST['end_time'];
    $types .= "s";
}

if (isset($_POST['location']) && !empty($_POST['location'])) {
    $update_fields[] = "location = ?";
    $params[] = $_POST['location'];
    $types .= "s";
}

if (isset($_POST['description'])) {
    $update_fields[] = "description = ?";
    $params[] = $_POST['description'];
    $types .= "s";
}

if (isset($_POST['organizer'])) {
    $update_fields[] = "organizer = ?";
    $params[] = $_POST['organizer'];
    $types .= "s";
}

if (isset($_POST['capacity'])) {
    $update_fields[] = "capacity = ?";
    $params[] = intval($_POST['capacity']);
    $types .= "i";
}

if (isset($_POST['status']) && !empty($_POST['status'])) {
    $valid_statuses = ['upcoming', 'ongoing', 'completed', 'cancelled'];
    if (!in_array($_POST['status'], $valid_statuses)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "error" => "Invalid status. Must be one of: " . implode(', ', $valid_statuses)
        ]);
        $conn->close();
        exit();
    }
    $update_fields[] = "status = ?";
    $params[] = $_POST['status'];
    $types .= "s";
}

// Check if there are fields to update
if (empty($update_fields)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "No fields to update"
    ]);
    $conn->close();
    exit();
}

// Add ID to parameters
$params[] = $event_id;
$types .= "i";

// Prepare SQL statement
$sql = "UPDATE events SET " . implode(", ", $update_fields) . " WHERE id = ?";
$stmt = $conn->prepare($sql);

// Bind parameters dynamically
$stmt->bind_param($types, ...$params);

// Execute query
if ($stmt->execute()) {
    echo json_encode([
        "success" => true
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Failed to update event"
    ]);
}

// Close connections
$stmt->close();
$conn->close();
?>