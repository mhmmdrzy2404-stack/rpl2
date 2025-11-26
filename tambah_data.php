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
    <title>Tambah Data - AEMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h1>Tambah Data</h1>
        <div class="card">
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label>Nama Data</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama data">
                    </div>
                    <div class="mb-3">
                        <label>Jenis Data</label>
                        <select class="form-control">
                            <option>Pilih jenis data</option>
                            <option>Kunjungan</option>
                            <option>Pemeriksaan</option>
                            <option>Laporan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea class="form-control" rows="3" placeholder="Masukkan deskripsi"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>