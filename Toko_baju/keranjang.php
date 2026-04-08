<?php session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keranjang</title>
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
<h2>Keranjang Belanja</h2>

<div class="cart-container">
    
    <div class="cart-item">
        <img src="Gambar_baju/kaos1.jpg" alt="Kaos Hitam" class="cart-img">
        <div class="cart-info">
            <h3>Kaos Hitam</h3>
            <p class="price">Rp 75.000</p>
            <div class="qty">
                <button>-</button>
                <span>1</span>
                <button>+</button>
            </div>
        </div>
        <div class="cart-action">
            <button class="hapus">Hapus</button>
        </div>
    </div>

</div>

<div class="cart-total">
    <h3>Total: Rp 75.000</h3>
    <button class="checkout">Checkout</button>
</div>

</div>

</body>
</html>
