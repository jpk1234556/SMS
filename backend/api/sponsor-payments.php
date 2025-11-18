<?php
require_once '../config.php';
require_login();
require_sponsor();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getPayment($conn, $_GET['id']);
        } else {
            getPayments($conn);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get all payments for the logged-in sponsor
function getPayments($conn) {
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
    
    // Get payments for this specific sponsor
    // Note: In a full implementation, you would have a separate payments table
    // For now, we'll generate payment records from student_sponsor data
    $query = "SELECT s.id as student_id, s.student_id as student_number, s.first_name, s.last_name, 
                     ss.amount, ss.start_date as date, ss.status,
                     sp.sponsor_name
              FROM students s 
              JOIN student_sponsor ss ON s.id = ss.student_id 
              JOIN sponsors sp ON ss.sponsor_id = sp.id
              WHERE ss.sponsor_id = ?
              ORDER BY ss.start_date DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $sponsorId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $payments = [];
    if ($result->num_rows > 0) {
        $counter = 1;
        while ($row = $result->fetch_assoc()) {
            $payments[] = [
                'id' => $counter++,
                'student_name' => $row['first_name'] . ' ' . $row['last_name'],
                'student_id' => $row['student_number'],
                'amount' => (float)$row['amount'],
                'date' => $row['date'],
                'status' => $row['status'],
                'receipt_url' => '#'
            ];
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($payments);
}

// Get a specific payment
function getPayment($conn, $id) {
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
    
    // Get a specific payment record
    // Note: In a full implementation, you would query a payments table
    // For now, we'll get data from student_sponsor and generate a payment record
    $query = "SELECT s.id as student_id, s.student_id as student_number, s.first_name, s.last_name, 
                     ss.amount, ss.start_date as date, ss.status, ss.created_at,
                     sp.sponsor_name
              FROM students s 
              JOIN student_sponsor ss ON s.id = ss.student_id 
              JOIN sponsors sp ON ss.sponsor_id = sp.id
              WHERE ss.sponsor_id = ? AND s.id = ?
              LIMIT 1";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $sponsorId, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $payment = [
            'id' => $id,
            'student_name' => $row['first_name'] . ' ' . $row['last_name'],
            'student_id' => $row['student_number'],
            'amount' => (float)$row['amount'],
            'date' => $row['date'],
            'status' => $row['status'],
            'receipt_url' => '#',
            'description' => 'Scholarship payment for ' . $row['sponsor_name'],
            'payment_method' => 'Bank Transfer'
        ];
        
        header('Content-Type: application/json');
        echo json_encode($payment);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Payment not found']);
    }
}
?>