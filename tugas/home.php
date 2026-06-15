<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$title = "Beranda | Biya Florist";
include "header.php";
?>

<div class="menu">
    <a href="home.php">Beranda</a>
    <a href="link1.php">About us</a>
    <a href="link2.php">Pricelist</a>
    <a href="link3.php">Contact Us</a>
    <a href="logout.php"
   onclick="return confirmLogout()">
   Logout
</a>

<div class="content">
    <div class="hero">
        <div class="hero-text">
            <span class="tag">
                ✿ Welcome to Biya Florist
            </span>
            <h2 class="page-title">
                Beautiful Flowers
                for Every Moment ✿
            </h2>
            <p class="page-desc">
                Selamat datang di <strong>Biya Florist</strong>,
                tempat di mana bunga menjadi media untuk
                menyampaikan rasa sayang, apresiasi,
                kebahagiaan, dan momen spesial.
                Kami menyediakan berbagai rangkaian bunga
                aesthetic dengan desain elegan dan
                harga terjangkau.
            </p>
            <div class="hero-btn">
                <a href="link2.php" class="btn-menu">
                    Lihat Pricelist
                </a>
                <a href="link3.php" class="btn-menu-outline">
                    Contact Us
                </a>
            </div>
        </div>
        <div class="hero-image">
            <img src="img/Biya 1.jpeg" alt="Biya Florist">
        </div>
    </div>
    <div class="section-title">
        ✿ Best Seller
    </div>
    <div class="product-grid">
        <div class="product-card">
            <img src="img/Biya 1.jpeg">
            <h3>Bucket Mawar (A)</h3>
            <p>Rp 75.000</p>
        </div>

        <div class="product-card">
            <img src="img/Biya 2.jpeg">
            <h3>Bucket Mawar (B)</h3>
            <p>Rp 75.000</p>
        </div>

        <div class="product-card">
            <img src="img/Biya 5.jpeg">
            <h3>Hand Bouquet</h3>
            <p>Rp 150.000</p>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>