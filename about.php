<?php
session_start();
if (!isset($_SESSION['aemin_logged_in'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>About - AEMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h1>Testamb (About)</h1>
        <div class="card">
            <div class="card-body">
                <h5>Sistem AEMIN</h5>
                <p><strong>Nama:</strong> AEMIN - Animal Examination Management and Information Network</p>
                <p><strong>Versi:</strong> 1.0</p>
                <p><strong>Deskripsi:</strong> Sistem manajemen kunjungan dan laporan untuk pemeriksaan hewan</p>
                <p><strong>Fitur:</strong></p>
                <ul>
                    <li>Manajemen Laporan Kunjungan</li>
                    <li>Jadwal Pemeriksaan</li>
                    <li>Data Passion Hewan</li>
                    <li>Dashboard Monitoring</li>
                </ul>
            </div>
        </div>
        <a href="dashboard.php" class="btn btn-secondary mt-3">← Kembali ke Dashboard</a>
    </div>
</body>
</html>