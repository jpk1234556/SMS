<?php
require_once '../config.php';
require_login();
require_sponsor();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getScholar($conn, $_GET['id']);
        } else {
            getScholars($conn);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get all scholars for the logged-in sponsor
function getScholars($conn) {
    // Get sponsor ID from session using the direct relationship
    $userId = $_SESSION['user_id'];
    
    $sponsorQuery = "SELECT s.id FROM sponsors s JOIN users u ON u.sponsor_id = s.id WHERE u.id = ?";
    $sponsorStmt = $conn->prepare($sponsorQuery);
    $sponsorStmt->bind_param("i", $userId);
    $sponsorStmt->execute();
    $sponsorResult = $sponsorStmt->get_result();
    $sponsor = $sponsorResult->fetch_assoc();
    
    if (!$sponsor) {
        // If no sponsor found, return empty array
        header('Content-Type: application/json');
        echo json_encode([]);
        return;
    }
    
    $sponsorId = $sponsor['id'];
    
    // Get scholars for this specific sponsor
    $query = "SELECT s.*, ss.amount, ss.start_date, ss.end_date, ss.status as scholarship_status 
              FROM students s 
              JOIN student_sponsor ss ON s.id = ss.student_id 
              WHERE ss.sponsor_id = ?
              ORDER BY ss.created_at DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $sponsorId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $scholars = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $scholars[] = $row;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($scholars);
}

// Get a specific scholar for the logged-in sponsor
function getScholar($conn, $id) {
    // Get sponsor ID from session using the direct relationship
    $userId = $_SESSION['user_id'];
    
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
    
    $stmt = $conn->prepare("SELECT s.*, ss.amount, ss.start_date, ss.end_date, ss.status as scholarship_status 
                           FROM students s 
                           JOIN student_sponsor ss ON s.id = ss.student_id 
                           WHERE s.id = ? AND ss.sponsor_id = ?");
    $stmt->bind_param("ii", $id, $sponsorId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $scholar = $result->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode($scholar);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Scholar not found']);
    }
    $stmt->close();
}
?>