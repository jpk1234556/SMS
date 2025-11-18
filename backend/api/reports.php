<?php
require_once '../config.php';
require_login();

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['type'])) {
            switch ($_GET['type']) {
                case 'students':
                    getStudentReport($conn);
                    break;
                case 'sponsors':
                    getSponsorReport($conn);
                    break;
                case 'progress':
                    getProgressReport($conn);
                    break;
                case 'financial':
                    getFinancialReport($conn);
                    break;
                default:
                    http_response_code(400);
                    echo json_encode(['error' => 'Invalid report type']);
                    break;
            }
        } else {
            // Return available report types
            $reports = [
                ['type' => 'students', 'name' => 'Student Report', 'description' => 'Overview of all students'],
                ['type' => 'sponsors', 'name' => 'Sponsor Report', 'description' => 'Overview of all sponsors'],
                ['type' => 'progress', 'name' => 'Progress Report', 'description' => 'Student academic progress overview'],
                ['type' => 'financial', 'name' => 'Financial Report', 'description' => 'Financial overview of scholarships']
            ];
            
            header('Content-Type: application/json');
            echo json_encode($reports);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get student report
function getStudentReport($conn) {
    // Get total students
    $totalQuery = "SELECT COUNT(*) as total FROM students";
    $totalResult = $conn->query($totalQuery);
    $totalStudents = $totalResult->fetch_assoc()['total'];
    
    // Get students by status
    $statusQuery = "SELECT status, COUNT(*) as count FROM students GROUP BY status";
    $statusResult = $conn->query($statusQuery);
    $studentsByStatus = [];
    if ($statusResult->num_rows > 0) {
        while ($row = $statusResult->fetch_assoc()) {
            $studentsByStatus[] = $row;
        }
    }
    
    // Get recent enrollments
    $recentQuery = "SELECT id, student_id, CONCAT(first_name, ' ', last_name) as name, enrollment_date, status FROM students ORDER BY enrollment_date DESC LIMIT 10";
    $recentResult = $conn->query($recentQuery);
    $recentEnrollments = [];
    if ($recentResult->num_rows > 0) {
        while ($row = $recentResult->fetch_assoc()) {
            $recentEnrollments[] = $row;
        }
    }
    
    $report = [
        'total_students' => $totalStudents,
        'by_status' => $studentsByStatus,
        'recent_enrollments' => $recentEnrollments
    ];
    
    header('Content-Type: application/json');
    echo json_encode($report);
}

// Get sponsor report
function getSponsorReport($conn) {
    // Get total sponsors
    $totalQuery = "SELECT COUNT(*) as total FROM sponsors";
    $totalResult = $conn->query($totalQuery);
    $totalSponsors = $totalResult->fetch_assoc()['total'];
    
    // Get sponsors by status
    $statusQuery = "SELECT status, COUNT(*) as count FROM sponsors GROUP BY status";
    $statusResult = $conn->query($statusQuery);
    $sponsorsByStatus = [];
    if ($statusResult->num_rows > 0) {
        while ($row = $statusResult->fetch_assoc()) {
            $sponsorsByStatus[] = $row;
        }
    }
    
    // Get total sponsorship amount
    $amountQuery = "SELECT SUM(sponsorship_amount) as total_amount FROM sponsors WHERE status = 'Active'";
    $amountResult = $conn->query($amountQuery);
    $totalAmount = $amountResult->fetch_assoc()['total_amount'] ?? 0;
    
    // Get recent sponsors
    $recentQuery = "SELECT id, sponsor_name, contact_person, email, sponsorship_amount, start_date, status FROM sponsors ORDER BY created_at DESC LIMIT 10";
    $recentResult = $conn->query($recentQuery);
    $recentSponsors = [];
    if ($recentResult->num_rows > 0) {
        while ($row = $recentResult->fetch_assoc()) {
            $recentSponsors[] = $row;
        }
    }
    
    $report = [
        'total_sponsors' => $totalSponsors,
        'by_status' => $sponsorsByStatus,
        'total_sponsorship_amount' => $totalAmount,
        'recent_sponsors' => $recentSponsors
    ];
    
    header('Content-Type: application/json');
    echo json_encode($report);
}

// Get progress report
function getProgressReport($conn) {
    // Get total progress records
    $totalQuery = "SELECT COUNT(*) as total FROM education_progress";
    $totalResult = $conn->query($totalQuery);
    $totalRecords = $totalResult->fetch_assoc()['total'];
    
    // Get average GPA
    $gpaQuery = "SELECT AVG(gpa) as average_gpa FROM education_progress WHERE gpa IS NOT NULL";
    $gpaResult = $conn->query($gpaQuery);
    $averageGpa = $gpaResult->fetch_assoc()['average_gpa'] ?? 0;
    
    // Get average attendance
    $attendanceQuery = "SELECT AVG(attendance_rate) as average_attendance FROM education_progress WHERE attendance_rate IS NOT NULL";
    $attendanceResult = $conn->query($attendanceQuery);
    $averageAttendance = $attendanceResult->fetch_assoc()['average_attendance'] ?? 0;
    
    // Get top performing students
    $topQuery = "SELECT s.student_id, CONCAT(s.first_name, ' ', s.last_name) as name, MAX(ep.gpa) as highest_gpa FROM education_progress ep JOIN students s ON ep.student_id = s.id WHERE ep.gpa IS NOT NULL GROUP BY ep.student_id, s.student_id, s.first_name, s.last_name ORDER BY highest_gpa DESC LIMIT 10";
    $topResult = $conn->query($topQuery);
    $topStudents = [];
    if ($topResult->num_rows > 0) {
        while ($row = $topResult->fetch_assoc()) {
            $topStudents[] = $row;
        }
    }
    
    $report = [
        'total_records' => $totalRecords,
        'average_gpa' => round($averageGpa, 2),
        'average_attendance' => round($averageAttendance, 2),
        'top_performing_students' => $topStudents
    ];
    
    header('Content-Type: application/json');
    echo json_encode($report);
}

// Get financial report
function getFinancialReport($conn) {
    // Get total sponsorship amount
    $totalSponsorshipQuery = "SELECT SUM(sponsorship_amount) as total FROM sponsors WHERE status = 'Active'";
    $totalSponsorshipResult = $conn->query($totalSponsorshipQuery);
    $totalSponsorship = $totalSponsorshipResult->fetch_assoc()['total'] ?? 0;
    
    // Get total scholarships (student-sponsor relationships)
    $totalScholarshipsQuery = "SELECT COUNT(*) as total FROM student_sponsor WHERE status = 'Active'";
    $totalScholarshipsResult = $conn->query($totalScholarshipsQuery);
    $totalScholarships = $totalScholarshipsResult->fetch_assoc()['total'];
    
    // Get total scholarship amount
    $totalAmountQuery = "SELECT SUM(amount) as total FROM student_sponsor WHERE status = 'Active'";
    $totalAmountResult = $conn->query($totalAmountQuery);
    $totalScholarshipAmount = $totalAmountResult->fetch_assoc()['total'] ?? 0;
    
    // Get sponsors with highest contributions
    $topSponsorsQuery = "SELECT sponsor_name, sponsorship_amount FROM sponsors WHERE status = 'Active' ORDER BY sponsorship_amount DESC LIMIT 10";
    $topSponsorsResult = $conn->query($topSponsorsQuery);
    $topSponsors = [];
    if ($topSponsorsResult->num_rows > 0) {
        while ($row = $topSponsorsResult->fetch_assoc()) {
            $topSponsors[] = $row;
        }
    }
    
    $report = [
        'total_sponsorship_amount' => $totalSponsorship,
        'total_active_scholarships' => $totalScholarships,
        'total_scholarship_amount' => $totalScholarshipAmount,
        'top_sponsors' => $topSponsors
    ];
    
    header('Content-Type: application/json');
    echo json_encode($report);
}
?>