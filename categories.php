<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['inventory_logged_in'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php 
    $current_page = 'categories.php';
    include 'sidebar.php'; 
    ?>
    
    <div class="col-md-9 col-lg-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-tags me-2"></i>Kategori Produk</h2>
            <button class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Tambah Kategori
            </button>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Daftar Kategori</h5>
            </div>
            <div class="card-body">
                <p>Halaman manajemen kategori produk. Fitur akan segera tersedia.</p>
                <a href="products.php" class="btn btn-primary">Kembali ke Produk</a>
            </div>
        </div>
    </div>
</body>
</html>