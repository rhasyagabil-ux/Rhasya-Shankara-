<?php
include_once 'koneksi.php';
$success_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    $target_dir = "Gambar_baju/";
    $target_file = $target_dir . basename($gambar);

    if (move_uploaded_file($tmp, $target_file)) {
        $sql = "INSERT INTO produk (nama, harga, deskripsi, gambar)
                VALUES ('$nama', '$harga', '$deskripsi', '$gambar')";

        if (mysqli_query($conn, $sql)) {
            $success_msg = "<div style='color:green; padding:10px; background:#d4edda; border-radius:5px; margin-bottom:20px;'>✅ Produk berhasil ditambahkan!</div>";
        } else {
            $success_msg = "<div style='color:red; padding:10px; background:#f8d7da; border-radius:5px; margin-bottom:20px;'>❌ Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $success_msg = "<div style='color:red; padding:10px; background:#f8d7da; border-radius:5px; margin-bottom:20px;'>❌ Gagal upload gambar. Pastikan folder Gambar_baju writable.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Produk - VINSTAGE</title>
<link rel="stylesheet" href="style.css">
<style>
/* FORM STYLES */
.form-container {
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    max-width:500px;
    margin-top:20px;
}

.form-group {
    margin-bottom:20px;
}

.form-group label {
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

.form-group input,
.form-group textarea {
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:6px;
    font-size:16px;
}

.form-group textarea {
    height:120px;
    resize:vertical;
}

.submit-btn {
    background:#28a745;
    color:white;
    padding:12px 30px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:16px;
    width:100%;
}

.submit-btn:hover {
    background:#218838;
}
</style>
</head>
<body>

<div class="navbar">
<div class="container nav-flex">

<div class="logo-area">
<img src="logo2.png" class="logo-img">
<h2 class="logo-text">VINSTAGE</h2>
</div>

<form class="search-box">
<input type="text" placeholder="Cari produk...">
<button type="submit">Cari</button>
</form>

<a href="logout.php" class="logout-btn">Logout</a>

</div>
</div>

<div class="container">

<h2>Tambah Produk Baru</h2>

<div class="form-container">
    <?= $success_msg ?>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Produk:</label>
            <input type="text" name="nama_produk" required>
        </div>
        
        <div class="form-group">
            <label>Harga (Rp):</label>
            <input type="number" name="harga" step="1000" required>
        </div>
        
        <div class="form-group">
            <label>Deskripsi:</label>
            <textarea name="deskripsi" required></textarea>
        </div>
        
        <div class="form-group">
            <label>Gambar (JPG/PNG):</label>
            <input type="file" name="gambar" accept="image/*" required>
        </div>
        
        <button type="submit" class="submit-btn">Tambah Produk</button>
    </form>
    
    <a href="index.php" class="btn" style="margin-top:20px;display:inline-block; width:100%; text-align:center;">← Kembali ke Produk</a>
</div>

</div>

</body>
</html>
