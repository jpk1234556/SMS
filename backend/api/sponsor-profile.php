<?php
require_once '../config.php';
require_login();
require_sponsor();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        getSponsorProfile($conn);
        break;
    case 'POST':
        updateSponsorProfile($conn);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get sponsor profile
function getSponsorProfile($conn) {
    // Get user ID from session
    $userId = $_SESSION['user_id'];
    
    // Get sponsor information using the direct relationship
    $sponsorQuery = "SELECT s.* FROM sponsors s JOIN users u ON u.sponsor_id = s.id WHERE u.id = ?";
    $sponsorStmt = $conn->prepare($sponsorQuery);
    $sponsorStmt->bind_param("i", $userId);
    $sponsorStmt->execute();
    $sponsorResult = $sponsorStmt->get_result();
    $sponsor = $sponsorResult->fetch_assoc();
    
    if (!$sponsor) {
        http_response_code(404);
        echo json_encode(['error' => 'Sponsor not found']);
        return;
    }
    
    header('Content-Type: application/json');
    echo json_encode($sponsor);
}

// Update sponsor profile
function updateSponsorProfile($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        return;
    }
    
    // Get user ID from session
    $userId = $_SESSION['user_id'];
    
    // Find sponsor ID using the direct relationship
    $sponsorQuery = "SELECT s.id FROM sponsors s JOIN users u ON u.sponsor_id = s.id WHERE u.id = ?";
    $sponsorStmt = $conn->prepare($sponsorQuery);
    $sponsorStmt->bind_param("i", $userId);
    $sponsorStmt->execute();
    $sponsorResult = $sponsorStmt->get_result();
    $sponsor = $sponsorResult->fetch_assoc();
    
    if (!$sponsor) {
        http_response_code(404);
        echo json_encode(['error' => 'Sponsor not found']);
        return;
    }
    
    $sponsorId = $sponsor['id'];
    
    // Update sponsor information in the database
    $updateQuery = "UPDATE sponsors SET 
                    sponsor_name = ?, 
                    contact_person = ?, 
                    email = ?, 
                    phone = ?, 
                    address = ?, 
                    sponsorship_amount = ?, 
                    start_date = ?, 
                    end_date = ?, 
                    status = ? 
                    WHERE id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("sssssssssi",
        $input['sponsor_name'],
        $input['contact_person'],
        $input['email'],
        $input['phone'],
        $input['address'],
        $input['sponsorship_amount'],
        $input['start_date'],
        $input['end_date'],
        $input['status'],
        $sponsorId
    );
    
    if ($updateStmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Profile updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update profile']);
    }
}
?>