<?php
require_once '../config.php';
require_login();
require_admin();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    getDashboardStats($conn);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

function getDashboardStats($conn) {
    // Get total students
    $studentQuery = "SELECT COUNT(*) as total FROM students WHERE status = 'Active'";
    $studentResult = $conn->query($studentQuery);
    $totalStudents = $studentResult->fetch_assoc()['total'] ?? 0;
    
    // Get total sponsors
    $sponsorQuery = "SELECT COUNT(*) as total FROM sponsors WHERE status = 'Active'";
    $sponsorResult = $conn->query($sponsorQuery);
    $totalSponsors = $sponsorResult->fetch_assoc()['total'] ?? 0;
    
    // Get total scholarships
    $scholarshipQuery = "SELECT COUNT(*) as total FROM student_sponsor WHERE status = 'Active'";
    $scholarshipResult = $conn->query($scholarshipQuery);
    $totalScholarships = $scholarshipResult->fetch_assoc()['total'] ?? 0;
    
    // Get average GPA
    $gpaQuery = "SELECT AVG(gpa) as average FROM education_progress WHERE gpa IS NOT NULL";
    $gpaResult = $conn->query($gpaQuery);
    $averageGpa = round($gpaResult->fetch_assoc()['average'] ?? 0, 2);
    
    // Get recent activity (simplified for demo)
    $recentActivity = [
        ['id' => 1, 'type' => 'student', 'message' => 'New student John Doe added', 'time' => '2 hours ago'],
        ['id' => 2, 'type' => 'sponsor', 'message' => 'Sponsor Global Education Fund updated', 'time' => '5 hours ago'],
        ['id' => 3, 'type' => 'progress', 'message' => 'Progress report submitted for Jane Smith', 'time' => '1 day ago'],
        ['id' => 4, 'type' => 'student', 'message' => 'Student Robert Johnson graduated', 'time' => '1 day ago'],
        ['id' => 5, 'type' => 'scholarship', 'message' => 'New scholarship assigned to Emily Davis', 'time' => '2 days ago']
    ];
    
    $stats = [
        'students' => $totalStudents,
        'sponsors' => $totalSponsors,
        'scholarships' => $totalScholarships,
        'average_gpa' => $averageGpa,
        'recent_activity' => $recentActivity
    ];
    
    header('Content-Type: application/json');
    echo json_encode($stats);
}
?>