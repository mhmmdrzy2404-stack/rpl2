<?php
require_once 'config.php';

echo "<h1>Test Database Connection</h1>";

// Test connection
if ($db->conn->connect_error) {
    die("Connection failed: " . $db->conn->connect_error);
} else {
    echo "<div class='alert alert-success'>✅ Database Connected Successfully!</div>";
}

// Test table animals
$result = $db->query("SELECT * FROM animals");
if ($result) {
    echo "<div class='alert alert-success'>✅ Table animals exists!</div>";
    echo "<p>Total data: " . $result->num_rows . "</p>";
    
    if ($result->num_rows > 0) {
        echo "<table class='table table-bordered'><tr><th>ID</th><th>Nama</th><th>Jenis</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>{$row['id']}</td><td>{$row['nama_hewan']}</td><td>{$row['jenis_hewan']}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<div class='alert alert-warning'>⚠️ Table animals is empty</div>";
    }
} else {
    echo "<div class='alert alert-danger'>❌ Table animals doesn't exist! Error: " . $db->conn->error . "</div>";
}

// Insert sample data if empty
if ($result->num_rows == 0) {
    echo "<h3>Inserting Sample Data...</h3>";
    $sample_data = [
        "INSERT INTO animals (nama_hewan, jenis_hewan, umur, deskripsi) VALUES ('Budi', 'Sapi', 3, 'Sapi perah sehat')",
        "INSERT INTO animals (nama_hewan, jenis_hewan, umur, deskripsi) VALUES ('Molly', 'Kambing', 2, 'Kambing etawa')",
        "INSERT INTO animals (nama_hewan, jenis_hewan, umur, deskripsi) VALUES ('Tommy', 'Ayam', 1, 'Ayam kampung')"
    ];
    
    $success_count = 0;
    foreach ($sample_data as $sql) {
        if ($db->query($sql)) {
            $success_count++;
            echo "<div class='alert alert-success'>✅ $sql</div>";
        } else {
            echo "<div class='alert alert-danger'>❌ Failed: $sql</div>";
        }
    }
    
    echo "<div class='alert alert-info'>Inserted $success_count sample data</div>";
}

echo "<a href='animals.php' class='btn btn-primary'>Kembali ke Data Hewan</a>";
?>