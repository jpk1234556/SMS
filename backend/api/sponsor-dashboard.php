<?php
require_once '../config.php';
require_login();
require_sponsor();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    getSponsorDashboardStats($conn);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

function getSponsorDashboardStats($conn) {
    // Get sponsor ID from session
    $userId = $_SESSION['user_id'];
    
    // Get sponsor information using the direct relationship
    $sponsorQuery = "SELECT s.id, s.sponsor_name, s.sponsorship_amount FROM sponsors s JOIN users u ON u.sponsor_id = s.id WHERE u.id = ?";
    $sponsorStmt = $conn->prepare($sponsorQuery);
    $sponsorStmt->bind_param("i", $userId);
    $sponsorStmt->execute();
    $sponsorResult = $sponsorStmt->get_result();
    $sponsorInfo = $sponsorResult->fetch_assoc();
    
    if (!$sponsorInfo) {
        http_response_code(404);
        echo json_encode(['error' => 'Sponsor information not found']);
        return;
    }
    
    $sponsorId = $sponsorInfo['id'];
    
    // Get total scholars sponsored by this sponsor
    $scholarQuery = "SELECT COUNT(*) as total FROM student_sponsor WHERE sponsor_id = ? AND status = 'Active'";
    $scholarStmt = $conn->prepare($scholarQuery);
    $scholarStmt->bind_param("i", $sponsorId);
    $scholarStmt->execute();
    $scholarResult = $scholarStmt->get_result();
    $totalScholars = $scholarResult->fetch_assoc()['total'] ?? 0;
    
    // Get total contribution
    $contributionQuery = "SELECT SUM(amount) as total FROM student_sponsor WHERE sponsor_id = ? AND status = 'Active'";
    $contributionStmt = $conn->prepare($contributionQuery);
    $contributionStmt->bind_param("i", $sponsorId);
    $contributionStmt->execute();
    $contributionResult = $contributionStmt->get_result();
    $totalContribution = $contributionResult->fetch_assoc()['total'] ?? 0;
    
    // Get ongoing scholarships
    $ongoingQuery = "SELECT COUNT(*) as total FROM student_sponsor WHERE sponsor_id = ? AND status = 'Active'";
    $ongoingStmt = $conn->prepare($ongoingQuery);
    $ongoingStmt->bind_param("i", $sponsorId);
    $ongoingStmt->execute();
    $ongoingResult = $ongoingStmt->get_result();
    $ongoingCount = $ongoingResult->fetch_assoc()['total'] ?? 0;
    
    // Get recent activity (simplified for demo)
    $recentActivity = [
        ['id' => 1, 'type' => 'scholarship', 'message' => 'New scholarship assigned to John Doe', 'time' => '2 days ago'],
        ['id' => 2, 'type' => 'payment', 'message' => 'Monthly payment processed', 'time' => '1 week ago'],
        ['id' => 3, 'type' => 'progress', 'message' => 'Progress report received for Jane Smith', 'time' => '1 week ago']
    ];
    
    $stats = [
        'scholar_count' => $totalScholars,
        'contribution_total' => $totalContribution,
        'ongoing_count' => $ongoingCount,
        'recent_activity' => $recentActivity
    ];
    
    header('Content-Type: application/json');
    echo json_encode($stats);
}
?>