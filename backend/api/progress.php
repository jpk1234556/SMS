<?php
require_once '../config.php';
require_login();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getProgressRecord($conn, $_GET['id']);
        } else if (isset($_GET['student_id'])) {
            getProgressByStudent($conn, $_GET['student_id']);
        } else {
            getProgressRecords($conn);
        }
        break;
    case 'POST':
        if (isset($_GET['id'])) {
            updateProgressRecord($conn, $_GET['id']);
        } else {
            createProgressRecord($conn);
        }
        break;
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteProgressRecord($conn, $_GET['id']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get all progress records
function getProgressRecords($conn) {
    $query = "SELECT ep.*, CONCAT(s.first_name, ' ', s.last_name) as student_name FROM education_progress ep LEFT JOIN students s ON ep.student_id = s.id ORDER BY ep.created_at DESC";
    $result = $conn->query($query);
    
    $progressRecords = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $progressRecords[] = $row;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($progressRecords);
}

// Get progress records for a specific student
function getProgressByStudent($conn, $student_id) {
    $stmt = $conn->prepare("SELECT * FROM education_progress WHERE student_id = ? ORDER BY academic_year DESC, semester DESC");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $progressRecords = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $progressRecords[] = $row;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($progressRecords);
    $stmt->close();
}

// Get a specific progress record
function getProgressRecord($conn, $id) {
    $stmt = $conn->prepare("SELECT ep.*, CONCAT(s.first_name, ' ', s.last_name) as student_name FROM education_progress ep LEFT JOIN students s ON ep.student_id = s.id WHERE ep.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $progressRecord = $result->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode($progressRecord);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Progress record not found']);
    }
    $stmt->close();
}

// Create a new progress record
function createProgressRecord($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        return;
    }
    
    // Required fields
    $required_fields = ['student_id', 'academic_year', 'semester', 'grade_level'];
    
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Missing required field: $field"]);
            return;
        }
    }
    
    // Sanitize input
    $student_id = intval($input['student_id']);
    $academic_year = sanitize_input($input['academic_year']);
    $semester = sanitize_input($input['semester']);
    $grade_level = sanitize_input($input['grade_level']);
    $school_name = isset($input['school_name']) ? sanitize_input($input['school_name']) : null;
    $gpa = isset($input['gpa']) ? floatval($input['gpa']) : null;
    $courses = isset($input['courses']) ? sanitize_input($input['courses']) : null;
    $achievements = isset($input['achievements']) ? sanitize_input($input['achievements']) : null;
    $challenges = isset($input['challenges']) ? sanitize_input($input['challenges']) : null;
    $attendance_rate = isset($input['attendance_rate']) ? floatval($input['attendance_rate']) : null;
    $comments = isset($input['comments']) ? sanitize_input($input['comments']) : null;
    
    // Check if student exists
    $stmt = $conn->prepare("SELECT id FROM students WHERE id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Student not found']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Insert new progress record
    $stmt = $conn->prepare("INSERT INTO education_progress (student_id, academic_year, semester, grade_level, school_name, gpa, courses, achievements, challenges, attendance_rate, comments) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssssss", $student_id, $academic_year, $semester, $grade_level, $school_name, $gpa, $courses, $achievements, $challenges, $attendance_rate, $comments);
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['id' => $stmt->insert_id, 'message' => 'Progress record created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error creating progress record: ' . $conn->error]);
    }
    $stmt->close();
}

// Update a progress record
function updateProgressRecord($conn, $id) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        return;
    }
    
    // Check if progress record exists
    $stmt = $conn->prepare("SELECT id FROM education_progress WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Progress record not found']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Build dynamic update query
    $fields = [];
    $types = "";
    $values = [];
    
    $allowed_fields = ['student_id', 'academic_year', 'semester', 'grade_level', 'school_name', 'gpa', 'courses', 'achievements', 'challenges', 'attendance_rate', 'comments'];
    
    foreach ($allowed_fields as $field) {
        if (isset($input[$field])) {
            $fields[] = "$field = ?";
            if (in_array($field, ['gpa', 'attendance_rate'])) {
                $types .= "d"; // d for decimal
                $values[] = floatval($input[$field]);
            } else {
                $types .= "s"; // s for string
                $values[] = sanitize_input($input[$field]);
            }
        }
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['error' => 'No valid fields to update']);
        return;
    }
    
    $values[] = $id;
    $types .= "i";
    
    $query = "UPDATE education_progress SET " . implode(", ", $fields) . " WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'Progress record updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error updating progress record: ' . $conn->error]);
    }
    $stmt->close();
}

// Delete a progress record
function deleteProgressRecord($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM education_progress WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['message' => 'Progress record deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Progress record not found']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error deleting progress record: ' . $conn->error]);
    }
    $stmt->close();
}
?>