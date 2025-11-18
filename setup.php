<?php
// Setup script for Scholarship Management System
// This script helps with initial configuration and setup

// Check if the script is being run from the command line
if (php_sapi_name() !== 'cli') {
    die('This script can only be run from the command line.');
}

echo "Scholarship Management System Setup Script\n";
echo "==========================================\n\n";

// Check if config.php exists
$configFile = __DIR__ . '/backend/config.php';
if (!file_exists($configFile)) {
    die("Error: config.php not found. Please ensure you have all the required files.\n");
}

// Include the config file to check database connection
require_once $configFile;

echo "Database Configuration\n";
echo "---------------------\n";
echo "Host: " . DB_HOST . "\n";
echo "Database: " . DB_NAME . "\n";
echo "Username: " . DB_USER . "\n";
echo "Password: " . (DB_PASS ? '****' : '(empty)') . "\n\n";

// Test database connection
echo "Testing database connection...\n";
if ($conn->connect_error) {
    echo "ERROR: Database connection failed: " . $conn->connect_error . "\n";
    echo "Please check your database configuration in backend/config.php\n";
} else {
    echo "SUCCESS: Database connection established.\n\n";
    
    // Check if tables exist
    $tables = ['users', 'students', 'sponsors', 'guardians', 'education_progress', 'student_sponsor'];
    echo "Checking database tables...\n";
    
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            echo "  ✓ $table table exists\n";
        } else {
            echo "  ✗ $table table is missing\n";
        }
    }
    
    echo "\n";
    
    // Check if default admin user exists
    $result = $conn->query("SELECT * FROM users WHERE username = 'admin'");
    if ($result && $result->num_rows > 0) {
        echo "Default admin user exists.\n";
        echo "IMPORTANT: Remember to change the default password after first login!\n";
    } else {
        echo "Default admin user is missing.\n";
        echo "You may need to import the database schema.\n";
    }
}

echo "\nSetup check complete.\n";
echo "For detailed deployment instructions, please refer to DEPLOYMENT.md\n";

$conn->close();
?>