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
    <title>Tambah Jadwal - AEMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h1>Tambah Jadwal</h1>
        <div class="card">
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label>Judul Jadwal</label>
                        <input type="text" class="form-control" placeholder="Masukkan judul jadwal">
                    </div>
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Waktu</label>
                        <input type="time" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Lokasi</label>
                        <input type="text" class="form-control" placeholder="Masukkan lokasi">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>