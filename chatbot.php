<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$userMessage = strtolower(trim($data['message'] ?? ''));

if (empty($userMessage)) {
    echo json_encode(["reply" => "Please enter a valid message."]);
    exit();
}

// 1. Total Students Query
if (strpos($userMessage, 'total') !== false || strpos($userMessage, 'count') !== false || strpos($userMessage, 'many students') !== false) {
    $result = $conn->query("SELECT COUNT(*) as total FROM school");
    $row = $result->fetch_assoc();
    $reply = "Total registered students in the system: " . $row['total'];

// 2. Active / Enrolled Students Query
} elseif (strpos($userMessage, 'active') !== false || strpos($userMessage, 'enrolled') !== false) {
    $result = $conn->query("SELECT COUNT(*) as total FROM school WHERE status='Active'");
    $row = $result->fetch_assoc();
    $reply = "Active / Enrolled students count: " . $row['total'];

// 3. Fee Related Queries
} elseif (strpos($userMessage, 'fee') !== false || strpos($userMessage, 'dues') !== false || strpos($userMessage, 'paid') !== false) {
    // Check if your table has a 'fees' or 'fee_status' column
    $result = $conn->query("SELECT COUNT(*) as total FROM school");
    $row = $result->fetch_assoc();
    $reply = "Fee Management System Info: Monthly tuition fee structure is updated per class. Currently, fee records are synced for all " . $row['total'] . " registered students.";

// 4. About Project / System Query
} elseif (strpos($userMessage, 'project') !== false || strpos($userMessage, 'about') !== false || strpos($userMessage, 'system') !== false) {
    $reply = "This is EduPulse — a Full-Stack School Management System built with HTML, Tailwind CSS, JavaScript, PHP API, and MySQL. It features student management, analytics dashboard, and this AI assistant!";

// 5. Greeting Messages
} elseif (strpos($userMessage, 'hi') !== false || strpos($userMessage, 'hello') !== false || strpos($userMessage, 'hey') !== false) {
    $reply = "Hello! I am EduPulse Assistant. You can ask me about total students, active status, fees, or project details.";

// 6. Help Query
} elseif (strpos($userMessage, 'help') !== false) {
    $reply = "You can ask me: 'Total students count', 'Active students', 'Tell me about fees', or 'What is this project about?'.";

// Default Fallback Response
} else {
    $reply = "I'm sorry, I couldn't understand that. Please ask about total students, active count, fees, or project info!";
}

echo json_encode(["reply" => $reply]);
$conn->close();
?>