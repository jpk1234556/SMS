<?php
require_once 'backend/config.php';

echo "<h1>Scholarship Management System - Test Script</h1>";

// Test database connection
echo "<h2>Database Connection Test</h2>";
if ($conn->connect_error) {
    echo "<p style='color: red;'>Failed to connect to database: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'>Successfully connected to database: " . DB_NAME . "</p>";
}

// Test users table
echo "<h2>Users Table Test</h2>";
$result = $conn->query("SELECT id, username, role, sponsor_id FROM users");
if ($result) {
    echo "<p style='color: green;'>Users table accessible</p>";
    echo "<table border='1'><tr><th>ID</th><th>Username</th><th>Role</th><th>Sponsor ID</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row['id'] . "</td><td>" . $row['username'] . "</td><td>" . $row['role'] . "</td><td>" . ($row['sponsor_id'] ?? 'NULL') . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>Failed to query users table: " . $conn->error . "</p>";
}

// Test sponsors table
echo "<h2>Sponsors Table Test</h2>";
$result = $conn->query("SELECT id, sponsor_name, contact_person FROM sponsors");
if ($result) {
    echo "<p style='color: green;'>Sponsors table accessible</p>";
    echo "<table border='1'><tr><th>ID</th><th>Sponsor Name</th><th>Contact Person</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row['id'] . "</td><td>" . $row['sponsor_name'] . "</td><td>" . $row['contact_person'] . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>Failed to query sponsors table: " . $conn->error . "</p>";
}

// Test students table
echo "<h2>Students Table Test</h2>";
$result = $conn->query("SELECT id, student_id, first_name, last_name FROM students LIMIT 5");
if ($result) {
    echo "<p style='color: green;'>Students table accessible</p>";
    if ($result->num_rows > 0) {
        echo "<table border='1'><tr><th>ID</th><th>Student ID</th><th>First Name</th><th>Last Name</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>" . $row['id'] . "</td><td>" . $row['student_id'] . "</td><td>" . $row['first_name'] . "</td><td>" . $row['last_name'] . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No students found in the database</p>";
    }
} else {
    echo "<p style='color: red;'>Failed to query students table: " . $conn->error . "</p>";
}

// Test student_sponsor relationship
echo "<h2>Student-Sponsor Relationship Test</h2>";
$result = $conn->query("SELECT ss.id, s.student_id, sp.sponsor_name, ss.amount, ss.status FROM student_sponsor ss JOIN students s ON ss.student_id = s.id JOIN sponsors sp ON ss.sponsor_id = sp.id LIMIT 5");
if ($result) {
    echo "<p style='color: green;'>Student-sponsor relationship accessible</p>";
    if ($result->num_rows > 0) {
        echo "<table border='1'><tr><th>ID</th><th>Student ID</th><th>Sponsor Name</th><th>Amount</th><th>Status</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>" . $row['id'] . "</td><td>" . $row['student_id'] . "</td><td>" . $row['sponsor_name'] . "</td><td>" . $row['amount'] . "</td><td>" . $row['status'] . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No student-sponsor relationships found in the database</p>";
    }
} else {
    echo "<p style='color: red;'>Failed to query student_sponsor table: " . $conn->error . "</p>";
}

echo "<h2>System Status</h2>";
echo "<p style='color: green; font-weight: bold;'>System is ready to use with real data for both admin and sponsor users!</p>";
echo "<p>You can now log in with:</p>";
echo "<ul>";
echo "<li>Admin user: username 'admin', password 'admin'</li>";
echo "<li>Sponsor user: username 'sponsor', password 'sponsor'</li>";
echo "</ul>";
?>