<?php
require_once '../config.php';
require_login();
require_admin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../../frontend/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container">
        <h1>Admin Dashboard</h1>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Students</h3>
                <p id="student-count">Loading...</p>
            </div>
            
            <div class="stat-card">
                <h3>Sponsors</h3>
                <p id="sponsor-count">Loading...</p>
            </div>
            
            <div class="stat-card">
                <h3>Active Scholarships</h3>
                <p id="scholarship-count">Loading...</p>
            </div>
        </div>
        
        <div class="dashboard-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="students.php" class="btn-primary">Manage Students</a>
                <a href="sponsors.php" class="btn-primary">Manage Sponsors</a>
                <a href="guardians.php" class="btn-primary">Manage Guardians</a>
                <a href="progress.php" class="btn-primary">Track Progress</a>
                <a href="reports.php" class="btn-primary">View Reports</a>
                <a href="users.php" class="btn-primary">Manage Users</a>
            </div>
        </div>
    </div>
    
    <script src="../../frontend/js/dashboard.js"></script>
</body>
</html>