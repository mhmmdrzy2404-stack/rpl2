<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="col-md-3 col-lg-2 sidebar p-0">
    <div class="p-3 text-center border-bottom">
        <h4><i class="fas fa-boxes"></i> INVENTORY</h4>
        <small>Management System</small>
    </div>
    
    <div class="p-3 border-bottom text-center">
        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center text-white mb-2" 
             style="width: 50px; height: 50px; font-size: 20px;">
            <?= strtoupper(substr($_SESSION['inventory_username'] ?? 'U', 0, 1)) ?>
        </div>
        <h6 class="mb-1"><?= $_SESSION['inventory_username'] ?? 'User' ?></h6>
        <small class="text-warning"><?= $_SESSION['inventory_role'] ?? 'Guest' ?></small>
    </div>

    <nav class="nav flex-column p-3">
        <a href="dashboard.php" class="nav-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
        </a>
        
        <div class="text-uppercase small text-muted mt-3 mb-2">Data Master</div>
        <a href="products.php" class="nav-link <?= $current_page === 'products.php' ? 'active' : '' ?>">
            <i class="fas fa-box me-2"></i>Data Produk
        </a>
        <a href="categories.php" class="nav-link <?= $current_page === 'categories.php' ? 'active' : '' ?>">
            <i class="fas fa-tags me-2"></i>Kategori
        </a>
        <a href="suppliers.php" class="nav-link <?= $current_page === 'suppliers.php' ? 'active' : '' ?>">
            <i class="fas fa-truck me-2"></i>Pemasok
        </a>
        
        <div class="text-uppercase small text-muted mt-3 mb-2">Transaksi</div>
        <a href="transactions.php" class="nav-link <?= $current_page === 'transactions.php' ? 'active' : '' ?>">
            <i class="fas fa-exchange-alt me-2"></i>Transaksi
        </a>
        
        <div class="text-uppercase small text-muted mt-3 mb-2">Laporan</div>
        <a href="reports.php" class="nav-link <?= $current_page === 'reports.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-bar me-2"></i>Laporan
        </a>
        
        <a href="logout.php" class="nav-link text-danger mt-3">
            <i class="fas fa-sign-out-alt me-2"></i>Logout
        </a>
    </nav>
</div>