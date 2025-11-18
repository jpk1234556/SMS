<header class="main-header">
    <div class="header-content">
        <h1><?php echo APP_NAME; ?></h1>
        <nav class="main-nav">
            <span>Welcome, <?php echo $_SESSION['username']; ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </div>
</header>