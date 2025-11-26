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
    <title>Tambah Data Hewan - AEMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h1>Tambah Data Passion Hewan</h1>
        <div class="card">
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label>Nama Hewan</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama hewan">
                    </div>
                    <div class="mb-3">
                        <label>Jenis Hewan</label>
                        <input type="text" class="form-control" placeholder="Masukkan jenis hewan">
                    </div>
                    <div class="mb-3">
                        <label>Umur</label>
                        <input type="number" class="form-control" placeholder="Masukkan umur (tahun)">
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea class="form-control" rows="3" placeholder="Masukkan deskripsi hewan"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Data Hewan</button>
                    <a href="passion_hewan.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>