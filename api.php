<?php
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

// 1. GET ALL STUDENTS (FETCH RECORDS)
if ($method === 'GET') {
    $result = $conn->query("SELECT * FROM school ORDER BY id DESC");
    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    echo json_encode($students);
    exit();
}

// 2. ADD NEW STUDENT (INSERT RECORD)
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!empty($data['name']) && !empty($data['class']) && !empty($data['guardian'])) {
        $name = $conn->real_escape_string($data['name']);
        $class = $conn->real_escape_string($data['class']);
        $guardian = $conn->real_escape_string($data['guardian']);
        $status = isset($data['status']) ? $conn->real_escape_string($data['status']) : 'Pending';

        $sql = "INSERT INTO school (name, class, guardian, status) VALUES ('$name', '$class', '$guardian', '$status')";

        if ($conn->query($sql)) {
            echo json_encode(["message" => "Student added successfully", "id" => $conn->insert_id]);
        } else {
            echo json_encode(["error" => "Insert failed: " . $conn->error]);
        }
    } else {
        echo json_encode(["error" => "Invalid input data"]);
    }
    exit();
}

// 3. DELETE STUDENT (REMOVE RECORD)
if ($method === 'DELETE') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id > 0) {
        $sql = "DELETE FROM school WHERE id = $id";
        if ($conn->query($sql)) {
            echo json_encode(["message" => "Student deleted successfully"]);
        } else {
            echo json_encode(["error" => "Delete failed"]);
        }
    } else {
        echo json_encode(["error" => "Invalid ID"]);
    }
    exit();
}

$conn->close();
?>