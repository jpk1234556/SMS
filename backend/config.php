<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'scholarship');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Session configuration
session_start();

// Application constants
define('APP_NAME', 'Scholarship Management System');
define('ADMIN_ROLE', 'admin');
define('SPONSOR_ROLE', 'sponsor');

// Helper function to sanitize input
function sanitize_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Helper function to check if user is logged in
function is_logged_in()
{
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// Helper function to check if user is admin
function is_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === ADMIN_ROLE;
}

// Helper function to check if user is sponsor
function is_sponsor()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === SPONSOR_ROLE;
}

// Redirect to login if not logged in
function require_login()
{
    if (!is_logged_in()) {
        header("Location: ../frontend/login.html");
        exit();
    }
}

// Redirect to dashboard if not admin
function require_admin()
{
    if (!is_admin()) {
        header("Location: ../frontend/dashboard.html");
        exit();
    }
}

// Redirect to dashboard if not sponsor
function require_sponsor()
{
    if (!is_sponsor()) {
        header("Location: ../frontend/dashboard.html");
        exit();
    }
}
?>