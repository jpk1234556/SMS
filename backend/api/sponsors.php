<?php
require_once '../config.php';
require_login();
require_admin();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getSponsor($conn, $_GET['id']);
        } else {
            getSponsors($conn);
        }
        break;
    case 'POST':
        if (isset($_GET['id'])) {
            updateSponsor($conn, $_GET['id']);
        } else {
            createSponsor($conn);
        }
        break;
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteSponsor($conn, $_GET['id']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get all sponsors
function getSponsors($conn) {
    $query = "SELECT * FROM sponsors ORDER BY created_at DESC";
    $result = $conn->query($query);
    
    $sponsors = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sponsors[] = $row;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($sponsors);
}

// Get a specific sponsor
function getSponsor($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM sponsors WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $sponsor = $result->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode($sponsor);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Sponsor not found']);
    }
    $stmt->close();
}

// Create a new sponsor
function createSponsor($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        return;
    }
    
    // Required fields
    $required_fields = ['sponsor_name', 'contact_person', 'email', 'phone'];
    
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Missing required field: $field"]);
            return;
        }
    }
    
    // Sanitize input
    $sponsor_name = sanitize_input($input['sponsor_name']);
    $contact_person = sanitize_input($input['contact_person']);
    $email = sanitize_input($input['email']);
    $phone = sanitize_input($input['phone']);
    $address = isset($input['address']) ? sanitize_input($input['address']) : null;
    $sponsorship_amount = isset($input['sponsorship_amount']) ? floatval($input['sponsorship_amount']) : null;
    $start_date = isset($input['start_date']) ? sanitize_input($input['start_date']) : null;
    $end_date = isset($input['end_date']) ? sanitize_input($input['end_date']) : null;
    $status = isset($input['status']) ? sanitize_input($input['status']) : 'Active';
    
    // Insert new sponsor
    $stmt = $conn->prepare("INSERT INTO sponsors (sponsor_name, contact_person, email, phone, address, sponsorship_amount, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $sponsor_name, $contact_person, $email, $phone, $address, $sponsorship_amount, $start_date, $end_date, $status);
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['id' => $stmt->insert_id, 'message' => 'Sponsor created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error creating sponsor: ' . $conn->error]);
    }
    $stmt->close();
}

// Update a sponsor
function updateSponsor($conn, $id) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        return;
    }
    
    // Check if sponsor exists
    $stmt = $conn->prepare("SELECT id FROM sponsors WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Sponsor not found']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Build dynamic update query
    $fields = [];
    $types = "";
    $values = [];
    
    $allowed_fields = ['sponsor_name', 'contact_person', 'email', 'phone', 'address', 'sponsorship_amount', 'start_date', 'end_date', 'status'];
    
    foreach ($allowed_fields as $field) {
        if (isset($input[$field])) {
            $fields[] = "$field = ?";
            $types .= (strpos($field, 'amount') !== false) ? "d" : "s"; // d for decimal, s for string
            $values[] = (strpos($field, 'amount') !== false) ? floatval($input[$field]) : sanitize_input($input[$field]);
        }
    }
    
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['error' => 'No valid fields to update']);
        return;
    }
    
    $values[] = $id;
    $types .= "i";
    
    $query = "UPDATE sponsors SET " . implode(", ", $fields) . " WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'Sponsor updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error updating sponsor: ' . $conn->error]);
    }
    $stmt->close();
}

// Delete a sponsor
function deleteSponsor($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM sponsors WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['message' => 'Sponsor deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Sponsor not found']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error deleting sponsor: ' . $conn->error]);
    }
    $stmt->close();
}
?>