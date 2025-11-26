<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['aemin_logged_in'])) {
    header('Location: index.php');
    exit;
}

// CREATE - Tambah jadwal
if (isset($_POST['tambah_jadwal'])) {
    $judul = $db->escape($_POST['judul']);
    $tanggal = $db->escape($_POST['tanggal']);
    $waktu = $db->escape($_POST['waktu']);
    $lokasi = $db->escape($_POST['lokasi']);
    $deskripsi = $db->escape($_POST['deskripsi']);
    
    $sql = "INSERT INTO schedules (judul, tanggal, waktu, lokasi, deskripsi) 
            VALUES ('$judul', '$tanggal', '$waktu', '$lokasi', '$deskripsi')";
    
    if ($db->query($sql)) {
        $success = "Jadwal berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan jadwal!";
    }
}

// READ - Ambil data jadwal
$result = $db->query("SELECT * FROM schedules ORDER BY tanggal DESC");
$schedules = [];
while ($row = $result->fetch_assoc()) {
    $schedules[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal - AEMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="col-md-9 col-lg-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-calendar me-2"></i>Jadwal Pemeriksaan</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="fas fa-plus me-1"></i>Tambah Jadwal
            </button>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <!-- Cards Jadwal -->
        <div class="row">
            <?php foreach ($schedules as $schedule): ?>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h6 class="card-title mb-0"><?= $schedule['judul'] ?></h6>
                    </div>
                    <div class="card-body">
                        <p><i class="fas fa-calendar-day me-2"></i> <?= $schedule['tanggal'] ?></p>
                        <p><i class="fas fa-clock me-2"></i> <?= $schedule['waktu'] ?></p>
                        <p><i class="fas fa-map-marker-alt me-2"></i> <?= $schedule['lokasi'] ?></p>
                        <p class="card-text"><?= $schedule['deskripsi'] ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modal Tambah Jadwal -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-calendar-plus me-2"></i>Tambah Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Judul Jadwal</label>
                            <input type="text" class="form-control" name="judul" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="tanggal" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Waktu</label>
                            <input type="time" class="form-control" name="waktu" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="lokasi" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah_jadwal" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>