<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Produk</title>
<link rel="stylesheet" href="style.css">
<style>

/* LAYOUT DETAIL */
.detail-container{
display:flex;
gap:40px;
margin-top:40px;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* GAMBAR */
.detail-img img{
width:350px;
border-radius:10px;
}

/* INFO */
.detail-info h2{
font-size:28px;
margin-bottom:10px;
}

.detail-price{
color:#e53935;
font-size:24px;
font-weight:bold;
margin-bottom:10px;
}

.detail-desc{
font-size:15px;
color:#555;
margin-bottom:20px;
}

/* BUTTON */
.buy-btn{
background:#ff3b3b;
color:white;
padding:10px 18px;
border-radius:6px;
text-decoration:none;
margin-right:10px;
}

.buy-btn:hover{
background:#e00000;
}

.back-btn{
background:#111;
color:white;
padding:10px 18px;
border-radius:6px;
text-decoration:none;
}

.back-btn:hover{
background:#000;
}

</style>
</head>

<body>

<div class="container">

<h2>Detail Produk</h2>

<div class="detail-container">

<div class="detail-img">
<img src="Gambar_baju/<?php echo $row['gambar']; ?>">
</div>


<div class="detail-info">

<h2><?php echo $row['nama']; ?></h2>

<div class="detail-price">
Rp <?php echo number_format($row['harga']); ?>
</div>

<p class="detail-desc">
<?php echo $row['deskripsi']; ?>
</p>

<a href="#" class="buy-btn">Beli Sekarang</a>
<a href="index.php" class="back-btn">Kembali</a>

</div>

</div>

</div>

</body>
</html>