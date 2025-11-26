<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['inventory_logged_in'])) {
    header('Location: index.php');
    exit;
}

$username = $_SESSION['inventory_username'];
$role = $_SESSION['inventory_role'];

// Get statistics
$total_products = $db->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_categories = $db->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];
$total_suppliers = $db->query("SELECT COUNT(*) as total FROM suppliers")->fetch_assoc()['total'];
$low_stock = $db->query("SELECT COUNT(*) as total FROM products WHERE stok < 10")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { background: #2c3e50; min-height: 100vh; color: white; }
        .sidebar .nav-link { color: #ecf0f1; padding: 12px 20px; border-left: 3px solid transparent; }
        .sidebar .nav-link:hover { background: #34495e; border-left: 3px solid #3498db; }
        .sidebar .nav-link.active { background: #34495e; border-left: 3px solid #3498db; color: #3498db; }
        .stat-card { border-radius: 10px; border: none; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3 text-center border-bottom">
                    <h4><i class="fas fa-boxes"></i> INVENTORY</h4>
                    <small>Management System</small>
                </div>
                
                <div class="p-3 border-bottom text-center">
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center text-white mb-2" 
                         style="width: 50px; height: 50px; font-size: 20px;">
                        <?= strtoupper(substr($username, 0, 1)) ?>
                    </div>
                    <h6 class="mb-1"><?= $username ?></h6>
                    <small class="text-warning"><?= $role ?></small>
                </div>

                <nav class="nav flex-column p-3">
                    <a href="dashboard.php" class="nav-link active">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    
                    <div class="text-uppercase small text-muted mt-3 mb-2">Data Master</div>
                    <a href="products.php" class="nav-link">
                        <i class="fas fa-box me-2"></i>Data Produk
                    </a>
                    <a href="categories.php" class="nav-link">
                        <i class="fas fa-tags me-2"></i>Kategori
                    </a>
                    <a href="suppliers.php" class="nav-link">
                        <i class="fas fa-truck me-2"></i>Pemasok
                    </a>
                    
                    <div class="text-uppercase small text-muted mt-3 mb-2">Transaksi</div>
                    <a href="transactions.php" class="nav-link">
                        <i class="fas fa-exchange-alt me-2"></i>Transaksi
                    </a>
                    
                    <div class="text-uppercase small text-muted mt-3 mb-2">Laporan</div>
                    <a href="reports.php" class="nav-link">
                        <i class="fas fa-chart-bar me-2"></i>Laporan
                    </a>
                    
                    <a href="logout.php" class="nav-link text-danger mt-3">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
                    <div class="text-muted">
                        Welcome, <strong><?= $username ?></strong>
                    </div>
                </div>

                <div class="alert alert-success">
                    <h5><i class="fas fa-check-circle me-2"></i>Login Berhasil!</h5>
                    Selamat datang di Sistem Inventory - Anda login sebagai <strong><?= $role ?></strong>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card text-white bg-primary">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3><?= $total_products ?></h3>
                                        <p>Total Produk</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-box fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card text-white bg-success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3><?= $total_categories ?></h3>
                                        <p>Kategori</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-tags fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card text-white bg-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3><?= $total_suppliers ?></h3>
                                        <p>Pemasok</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-truck fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card text-white bg-danger">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3><?= $low_stock ?></h3>
                                        <p>Stok Rendah</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3 mb-3">
                                <a href="products.php" class="btn btn-outline-primary btn-lg w-100 py-3">
                                    <i class="fas fa-box fa-2x mb-2"></i><br>
                                    Kelola Produk
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="transactions.php" class="btn btn-outline-success btn-lg w-100 py-3">
                                    <i class="fas fa-exchange-alt fa-2x mb-2"></i><br>
                                    Transaksi
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="reports.php" class="btn btn-outline-warning btn-lg w-100 py-3">
                                    <i class="fas fa-chart-bar fa-2x mb-2"></i><br>
                                    Laporan
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="suppliers.php" class="btn btn-outline-info btn-lg w-100 py-3">
                                    <i class="fas fa-truck fa-2x mb-2"></i><br>
                                    Pemasok
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>