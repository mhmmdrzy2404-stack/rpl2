<?php
// C:\xampp\htdocs\aemin-final\navbar.php
$username = $_SESSION['aemin_username'] ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-clinic-medical me-2"></i>AEMIN
        </a>
        
        <div class="navbar-text ms-auto text-white">
            <i class="fas fa-user me-1"></i>Welcome, <strong><?= $username ?></strong>! | 
            <a href="logout.php" class="text-warning"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
        </div>
    </div>
</nav>