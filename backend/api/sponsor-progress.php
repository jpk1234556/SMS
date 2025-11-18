<?php
require_once '../config.php';
require_login();
require_sponsor();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        getProgressReports($conn);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get progress reports for the logged-in sponsor's scholars
function getProgressReports($conn) {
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
    
    // Get progress reports for scholars sponsored by this sponsor
    $query = "SELECT ep.*, s.student_id as student_number, s.first_name, s.last_name,
                     CONCAT(s.first_name, ' ', s.last_name) as student_name
              FROM education_progress ep
              JOIN students s ON ep.student_id = s.id
              JOIN student_sponsor ss ON s.id = ss.student_id
              WHERE ss.sponsor_id = ?
              ORDER BY ep.updated_at DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $sponsorId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reports = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $reports[] = [
                'student_id' => $row['student_number'],
                'student_name' => $row['student_name'],
                'academic_year' => $row['academic_year'],
                'semester' => $row['semester'],
                'gpa' => (float)$row['gpa'],
                'attendance_rate' => (float)$row['attendance_rate'],
                'courses' => $row['courses'],
                'last_updated' => $row['updated_at']
            ];
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($reports);
}
?>