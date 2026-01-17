<?php
// students.php

header("Content-Type: application/json");

// Database connection
$host = "localhost";   // change if needed
$user = "root";        // your DB username
$pass = "";            // your DB password
$db   = "school";      // your DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["message" => "Database connection failed: " . $conn->connect_error]));
}

// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);
$action = $input["action"] ?? "";

// CRUD operations
switch ($action) {
    case "create":
        $name   = $conn->real_escape_string($input["name"]);
        $age    = (int)$input["age"];
        $course = $conn->real_escape_string($input["course"]);

        $sql = "INSERT INTO students (name, age, course) VALUES ('$name', $age, '$course')";
        if ($conn->query($sql)) {
            echo json_encode(["message" => "Student added successfully"]);
        } else {
            echo json_encode(["message" => "Error: " . $conn->error]);
        }
        break;

    case "read":
        $result = $conn->query("SELECT * FROM students ORDER BY id DESC");
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        echo json_encode($students);
        break;

    case "update":
        $id     = (int)$input["id"];
        $name   = $conn->real_escape_string($input["name"]);
        $age    = (int)$input["age"];
        $course = $conn->real_escape_string($input["course"]);

        $sql = "UPDATE students SET name='$name', age=$age, course='$course' WHERE id=$id";
        if ($conn->query($sql)) {
            echo json_encode(["message" => "Student updated successfully"]);
        } else {
            echo json_encode(["message" => "Error: " . $conn->error]);
        }
        break;

    case "delete":
        $id = (int)$input["id"];
        $sql = "DELETE FROM students WHERE id=$id";
        if ($conn->query($sql)) {
            echo json_encode(["message" => "Student deleted successfully"]);
        } else {
            echo json_encode(["message" => "Error: " . $conn->error]);
        }
        break;

    default:
        echo json_encode(["message" => "Invalid action"]);
}

$conn->close();
?>
