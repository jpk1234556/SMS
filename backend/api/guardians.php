<?php
require_once '../config.php';
require_login();
require_admin();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getGuardian($conn, $_GET['id']);
        } else if (isset($_GET['student_id'])) {
            getGuardiansByStudent($conn, $_GET['student_id']);
        } else {
            getGuardians($conn);
        }
        break;
    case 'POST':
        if (isset($_GET['id'])) {
            updateGuardian($conn, $_GET['id']);
        } else {
            createGuardian($conn);
        }
        break;
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteGuardian($conn, $_GET['id']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get all guardians
function getGuardians($conn) {
    $query = "SELECT g.*, CONCAT(s.first_name, ' ', s.last_name) as student_name FROM guardians g LEFT JOIN students s ON g.student_id = s.id ORDER BY g.created_at DESC";
    $result = $conn->query($query);
    
    $guardians = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $guardians[] = $row;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($guardians);
}

// Get guardians for a specific student
function getGuardiansByStudent($conn, $student_id) {
    $stmt = $conn->prepare("SELECT * FROM guardians WHERE student_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $guardians = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $guardians[] = $row;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($guardians);
    $stmt->close();
}

// Get a specific guardian
function getGuardian($conn, $id) {
    $stmt = $conn->prepare("SELECT g.*, CONCAT(s.first_name, ' ', s.last_name) as student_name FROM guardians g LEFT JOIN students s ON g.student_id = s.id WHERE g.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $guardian = $result->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode($guardian);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Guardian not found']);
    }
    $stmt->close();
}

// Create a new guardian
function createGuardian($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        return;
    }
    
    // Required fields
    $required_fields = ['student_id', 'first_name', 'last_name', 'relationship'];
    
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Missing required field: $field"]);
            return;
        }
    }
    
    // Sanitize input
    $student_id = intval($input['student_id']);
    $first_name = sanitize_input($input['first_name']);
    $last_name = sanitize_input($input['last_name']);
    $relationship = sanitize_input($input['relationship']);
    $email = isset($input['email']) ? sanitize_input($input['email']) : null;
    $phone = isset($input['phone']) ? sanitize_input($input['phone']) : null;
    $address = isset($input['address']) ? sanitize_input($input['address']) : null;
    $occupation = isset($input['occupation']) ? sanitize_input($input['occupation']) : null;
    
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
    
    // Insert new guardian
    $stmt = $conn->prepare("INSERT INTO guardians (student_id, first_name, last_name, relationship, email, phone, address, occupation) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $student_id, $first_name, $last_name, $relationship, $email, $phone, $address, $occupation);
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['id' => $stmt->insert_id, 'message' => 'Guardian created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error creating guardian: ' . $conn->error]);
    }
    $stmt->close();
}

// Update a guardian
function updateGuardian($conn, $id) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        return;
    }
    
    // Check if guardian exists
    $stmt = $conn->prepare("SELECT id FROM guardians WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Guardian not found']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Build dynamic update query
    $fields = [];
    $types = "";
    $values = [];
    
    $allowed_fields = ['student_id', 'first_name', 'last_name', 'relationship', 'email', 'phone', 'address', 'occupation'];
    
    foreach ($allowed_fields as $field) {
        if (isset($input[$field])) {
            $fields[] = "$field = ?";
            $types .= "s"; // All treated as strings for simplicity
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
    
    $query = "UPDATE guardians SET " . implode(", ", $fields) . " WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'Guardian updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error updating guardian: ' . $conn->error]);
    }
    $stmt->close();
}

// Delete a guardian
function deleteGuardian($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM guardians WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['message' => 'Guardian deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Guardian not found']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error deleting guardian: ' . $conn->error]);
    }
    $stmt->close();
}
?>