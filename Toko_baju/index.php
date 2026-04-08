<?php
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}

include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Toko Baju Online</title>
<link rel="stylesheet" href="style.css">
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

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2>Produk Kami</h2>

    <a href="tambah_produk_fixed.php" class="btn">+ Tambah Produk</a>
</div>

<div class="product-grid">

<?php while($row = mysqli_fetch_assoc($data)) { ?>

<div class="card">

<img src="Gambar_baju/<?php echo $row['gambar']; ?>" alt="gambar produk">

<h3><?php echo $row['nama']; ?></h3>

<p class="price">
Rp <?php echo number_format($row['harga']); ?>
</p>

<p><?php echo $row['deskripsi']; ?></p>

<a href="detail.php?id=<?php echo $row['id']; ?>" class="btn">
Lihat Detail
</a>

</div>

<?php } ?>

</div>

</div>

</body>
</html>