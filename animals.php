<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['aemin_logged_in'])) {
    header('Location: index.php');
    exit;
}

// CREATE - Tambah data hewan
if (isset($_POST['tambah_hewan'])) {
    $nama_hewan = $db->escape($_POST['nama_hewan']);
    $jenis_hewan = $db->escape($_POST['jenis_hewan']);
    $umur = $db->escape($_POST['umur']);
    $deskripsi = $db->escape($_POST['deskripsi']);
    
    $sql = "INSERT INTO animals (nama_hewan, jenis_hewan, umur, deskripsi) 
            VALUES ('$nama_hewan', '$jenis_hewan', '$umur', '$deskripsi')";
    
    if ($db->query($sql)) {
        $success = "Data hewan berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan data hewan! Error: " . $db->conn->error;
    }
}

// READ - Ambil data hewan dengan error handling
$animals = [];
$result = $db->query("SELECT * FROM animals ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $animals[] = $row;
    }
} else {
    $error = "Error mengambil data: " . $db->conn->error;
}

// DELETE - Hapus data hewan
if (isset($_GET['hapus'])) {
    $id = $db->escape($_GET['hapus']);
    $sql = "DELETE FROM animals WHERE id = '$id'";
    
    if ($db->query($sql)) {
        $success = "Data hewan berhasil dihapus!";
        header("Location: animals.php");
        exit;
    } else {
        $error = "Gagal menghapus data hewan!";
    }
}

// DEBUG: Tampilkan jumlah data
$debug_count = count($animals);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hewan - AEMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="col-md-9 col-lg-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-paw me-2"></i>Data Hewan</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="fas fa-plus me-1"></i>Tambah Hewan
            </button>
        </div>

        <!-- Debug Info -->
        <div class="alert alert-info">
            <strong>Debug Info:</strong> 
            Total data hewan: <?= $debug_count ?> |
            <a href="test_db.php" class="btn btn-sm btn-outline-primary">Test Database</a>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <!-- Tabel Data Hewan -->
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Daftar Hewan</h5>
                <span class="badge bg-primary"><?= count($animals) ?> Data</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nama Hewan</th>
                                <th>Jenis</th>
                                <th>Umur</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($animals)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-database fa-3x mb-3 d-block"></i>
                                        <h5>Belum ada data hewan</h5>
                                        <p>Klik tombol "Tambah Hewan" untuk menambah data pertama</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($animals as $animal): ?>
                                <tr>
                                    <td><?= $animal['id'] ?></td>
                                    <td><strong><?= $animal['nama_hewan'] ?></strong></td>
                                    <td>
                                        <span class="badge bg-success"><?= $animal['jenis_hewan'] ?></span>
                                    </td>
                                    <td><?= $animal['umur'] ?> tahun</td>
                                    <td><?= $animal['deskripsi'] ?></td>
                                    <td>
                                        <a href="animals.php?hapus=<?= $animal['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Yakin hapus data <?= $animal['nama_hewan'] ?>?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Hewan -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Data Hewan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Hewan *</label>
                            <input type="text" class="form-control" name="nama_hewan" placeholder="Contoh: Si Manis" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Hewan *</label>
                            <input type="text" class="form-control" name="jenis_hewan" placeholder="Contoh: Kucing, Anjing, Sapi" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Umur (tahun) *</label>
                            <input type="number" class="form-control" name="umur" min="0" max="50" placeholder="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" rows="3" placeholder="Deskripsi kondisi hewan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah_hewan" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>