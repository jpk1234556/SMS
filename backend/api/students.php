<?php
require_once '../config.php';
require_login();
require_admin();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getStudent($conn, $_GET['id']);
        } else {
            getStudents($conn);
        }
        break;
    case 'POST':
        if (isset($_GET['id'])) {
            updateStudent($conn, $_GET['id']);
        } else {
            createStudent($conn);
        }
        break;
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteStudent($conn, $_GET['id']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get all students
function getStudents($conn) {
    $query = "SELECT * FROM students ORDER BY created_at DESC";
    $result = $conn->query($query);
    
    $students = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($students);
}

// Get a specific student
function getStudent($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $student = $result->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode($student);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Student not found']);
    }
    $stmt->close();
}

// Create a new student
function createStudent($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        return;
    }
    
    // Required fields
    $required_fields = ['student_id', 'first_name', 'last_name', 'date_of_birth', 'gender', 'enrollment_date'];
    
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Missing required field: $field"]);
            return;
        }
    }
    
    // Sanitize input
    $student_id = sanitize_input($input['student_id']);
    $first_name = sanitize_input($input['first_name']);
    $last_name = sanitize_input($input['last_name']);
    $date_of_birth = sanitize_input($input['date_of_birth']);
    $gender = sanitize_input($input['gender']);
    $email = isset($input['email']) ? sanitize_input($input['email']) : null;
    $phone = isset($input['phone']) ? sanitize_input($input['phone']) : null;
    $address = isset($input['address']) ? sanitize_input($input['address']) : null;
    $enrollment_date = sanitize_input($input['enrollment_date']);
    $status = isset($input['status']) ? sanitize_input($input['status']) : 'Active';
    
    // Check if student_id already exists
    $stmt = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Student ID already exists']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Insert new student
    $stmt = $conn->prepare("INSERT INTO students (student_id, first_name, last_name, date_of_birth, gender, email, phone, address, enrollment_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", $student_id, $first_name, $last_name, $date_of_birth, $gender, $email, $phone, $address, $enrollment_date, $status);
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['id' => $stmt->insert_id, 'message' => 'Student created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error creating student: ' . $conn->error]);
    }
    $stmt->close();
}

// Update a student
function updateStudent($conn, $id) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        return;
    }
    
    // Check if student exists
    $stmt = $conn->prepare("SELECT id FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Student not found']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Build dynamic update query
    $fields = [];
    $types = "";
    $values = [];
    
    $allowed_fields = ['student_id', 'first_name', 'last_name', 'date_of_birth', 'gender', 'email', 'phone', 'address', 'enrollment_date', 'status'];
    
    foreach ($allowed_fields as $field) {
        if (isset($input[$field])) {
            $fields[] = "$field = ?";
            $types .= strpos($field, 'date') !== false ? "s" : "s"; // All treated as strings for simplicity
            $values[] = sanitize_input($input[$field]);
        }
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['error' => 'No valid fields to update']);
        return;
    }
    
    $values[] = $id;
    $types .= "i";
    
    $query = "UPDATE students SET " . implode(", ", $fields) . " WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'Student updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error updating student: ' . $conn->error]);
    }
    $stmt->close();
}

// Delete a student
function deleteStudent($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['message' => 'Student deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Student not found']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error deleting student: ' . $conn->error]);
    }
    $stmt->close();
}
?>