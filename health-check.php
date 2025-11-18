<?php
// Health check script for Scholarship Management System
// This script checks if all components are working correctly

header('Content-Type: application/json');

$response = [
    'status' => 'ok',
    'timestamp' => date('Y-m-d H:i:s'),
    'checks' => []
];

// Check database connection
try {
    // Include the config file
    require_once __DIR__ . '/backend/config.php';
    
    // Test database connection
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }
    
    $response['checks']['database'] = [
        'status' => 'ok',
        'message' => 'Database connection successful'
    ];
    
    // Check if required tables exist
    $requiredTables = ['users', 'students', 'sponsors', 'guardians', 'education_progress', 'student_sponsor'];
    $missingTables = [];
    
    foreach ($requiredTables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if (!$result || $result->num_rows === 0) {
            $missingTables[] = $table;
        }
    }
    
    if (empty($missingTables)) {
        $response['checks']['tables'] = [
            'status' => 'ok',
            'message' => 'All required tables exist'
        ];
    } else {
        $response['checks']['tables'] = [
            'status' => 'error',
            'message' => 'Missing tables: ' . implode(', ', $missingTables)
        ];
        $response['status'] = 'error';
    }
    
    // Check if default admin user exists
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE username = 'admin'");
    if ($result) {
        $row = $result->fetch_assoc();
        if ($row['count'] > 0) {
            $response['checks']['admin_user'] = [
                'status' => 'ok',
                'message' => 'Default admin user exists'
            ];
        } else {
            $response['checks']['admin_user'] = [
                'status' => 'warning',
                'message' => 'Default admin user not found (this may be OK if you have created your own admin user)'
            ];
        }
    }
    
    $conn->close();
    
} catch (Exception $e) {
    $response['checks']['database'] = [
        'status' => 'error',
        'message' => $e->getMessage()
    ];
    $response['status'] = 'error';
}

// Check API endpoints
$apiEndpoints = [
    '/backend/api/students.php',
    '/backend/api/sponsors.php',
    '/backend/api/guardians.php',
    '/backend/api/progress.php'
];

$failedEndpoints = [];

foreach ($apiEndpoints as $endpoint) {
    $url = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $endpoint;
    
    // Use cURL to check if endpoint is accessible
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode >= 200 && $httpCode < 300) {
        $response['checks'][$endpoint] = [
            'status' => 'ok',
            'message' => 'API endpoint accessible'
        ];
    } else {
        $failedEndpoints[] = $endpoint;
        $response['checks'][$endpoint] = [
            'status' => 'error',
            'message' => 'API endpoint not accessible (HTTP ' . $httpCode . ')'
        ];
        $response['status'] = 'error';
    }
}

// Overall status
if ($response['status'] === 'ok' && empty($failedEndpoints)) {
    $response['message'] = 'All systems operational';
} else {
    $response['message'] = 'Some components are not working correctly';
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>