<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$title = "Pricelist | Biya Florist";
include "header.php";
?>

<div class="menu">
    <a href="home.php">Beranda</a>
    <a href="link1.php">About us</a>
    <a href="link2.php">Pricelist</a>
    <a href="link3.php">Contact Us</a>
    <a href="logout.php" onclick="return confirmLogout()">
        Logout
    </a>
</div>

<div class="content">

    <span class="tag">
        Biya Florist Catalog
    </span>

    <h2 class="page-title">
        Pricelist
        <span class="highlight">
            Biya Florist
        </span>
    </h2>

    <p class="page-desc">
        Temukan berbagai rangkaian bunga aesthetic
        yang cocok untuk hadiah wisuda, ulang tahun,
        anniversary dan momen spesial lainnya!
    </p>

    <div class="catalog-grid">

        <div class="catalog-card">
            <img src="img/Biya 1.jpeg">
            <div class="catalog-content">
                <h3>Bucket Mawar (A)</h3>
                <p>
                    Bucket bunga mawar kuncup tropis 5 kuntum
                </p>
                <span>Rp 75.000</span>
            </div>
        </div>

        <div class="catalog-card">
            <img src="img/Biya 2.jpeg">
            <div class="catalog-content">
                <h3>Bucket Mawar (B)</h3>
                <p>
                    Bucket bunga mawar premium 6 kuntum
                </p>
                <span>Rp 75.000</span>
            </div>
        </div>

        <div class="catalog-card">
            <img src="img/Biya 3.jpeg">
            <div class="catalog-content">
                <h3>Bucket Uang</h3>
                <p>
                    Cocok untuk hadiah ulang tahun,
                    wisuda, maupun surprise.
                </p>
                <span>Rp 75.000</span>
            </div>
        </div>

        <div class="catalog-card">
            <img src="img/Biya 4.jpeg">
            <div class="catalog-content">
                <h3>Bucket Mawar Satin</h3>
                <p>
                    Mawar yang dirangkai dari pita satin
                </p>
                <span>Rp 170.000</span>
            </div>
        </div>

        <div class="catalog-card">
            <img src="img/Biya 5.jpeg">
            <div class="catalog-content">
                <h3>Hand Bouquet</h3>
                <p>
                    Hand bouquet premium untuk
                    momen spesialmu!
                </p>
                <span>Rp 150.000</span>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>