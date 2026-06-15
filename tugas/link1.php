<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$title = "Perkenalan | Biya Florist";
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
</div>
<div class="content">

    <span class="tag">
        About Biya Florist
    </span>

    <h2 class="page-title">
        Cerita di Balik
        <span class="highlight">
            Biya Florist
        </span>
    </h2>

    <p class="page-desc">
        Mengenal lebih dekat perjalanan awal
        berdirinya usaha florist yang dibangun
        dengan penuh makna dan perasaan.
    </p>

    <div class="story-layout">
        <div class="story-image">
            <img src="img/Biya 4.jpeg" alt="Biya Florist">
        </div>
        <div class="story-text">
            <div class="story-card">
                <h3>Awal Berdiri</h3>
                <p>
                    Biya Florist merupakan usaha di bidang
                    rangkaian bunga yang didirikan pada
                    <strong>23 April 2024</strong>,
                    menjelang kelulusan SMK.
                    Usaha ini dirintis oleh
                    <strong>Nabila Putri Ardina</strong>,
                    yang akrab dipanggil Biya.
                </p>
            </div>

            <div class="story-card">
                <h3>Inspirasi Usaha</h3>
                <p>
                    Ide pendirian usaha ini berasal dari
                    sebuah pengalaman pribadi yang sangat
                    berkesan. Saat menerima bunga untuk
                    pertama kalinya, muncul perasaan bahagia,
                    dihargai, dan spesial yang belum pernah
                    dirasakan sebelumnya.
                </p>
            </div>

            <div class="story-card">
                <h3>Harapan Biya Florist</h3>
                <p>
                    Dari pengalaman tersebut, lahirlah
                    keinginan untuk menghadirkan kebahagiaan
                    yang sama bagi orang lain. Biya Florist
                    hadir sebagai media untuk menyampaikan
                    perhatian, kasih sayang, apresiasi,
                    dan momen spesial dengan cara yang
                    elegan dan bermakna.
                </p>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>