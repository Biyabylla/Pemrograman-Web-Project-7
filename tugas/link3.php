<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$title = "Contact Us | Biya Florist";
include "header.php";
?>

<div class="menu">
    <a href="home.php">Beranda</a>
    <a href="link1.php">About us</a>
    <a href="link2.php">Pricelist</a>
    <a href="link3.php">Contact Us</a>
    <a href="logout.php"
   onclick="return confirmLogout()">
   Logout </a>
</div>

<div class="content">
    <span class="tag">Get In Touch</span>

    <h2 class="page-title">
        Contact
        <span class="highlight">Biya Florist</span>
    </h2>

    <p class="page-desc">
        Ingin pesan bouquet? Ingin bertanya lebih lanjut? Hubungi kami melalui WhatsApp atau kunjungi media sosial Biya Florist.
    </p>

    <div class="contact-layout">
        <div class="contact-info">

            <div class="contact-card">
                <h3>Lokasi</h3>
                <p>Nganjuk, Jawa Timur, Indonesia</p>
            </div>

            <div class="contact-card">
                <h3>Jam Operasional</h3>
                <p>Setiap hari<br>08.00 - 21.00 WIB</p>
            </div>

            <div class="contact-card">
                <h3>WhatsApp</h3>
                <p>Hubungi kami untuk pemesanan bouquet dan informasi lebih lanjut.</p>

                <a href="https://wa.me/62895386144530?text=Halo%20Biya%20Florist" target="_blank" class="contact-btn">
                    Hubungi WhatsApp
                </a>
            </div>

        </div>

        <div class="social-section">
            <div class="social-card">
                <h3>Follow Biya Florist</h3>

                <p>
                    Kunjungi media sosial kami untuk melihat update bouquet, katalog terbaru, dan testimoni pelanggan.
                </p>

                <a href="https://www.instagram.com/biya_florist" target="_blank" class="social-btn instagram">
                    Kunjungi Instagram
                </a>

                <a href="https://www.tiktok.com/@biya.florist?_r=1&_t=ZS-97Cq2JArbHt" target="_blank" class="social-btn tiktok">
                    Kunjungi TikTok
                </a>

            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
