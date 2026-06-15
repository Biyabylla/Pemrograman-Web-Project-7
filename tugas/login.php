<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: home.php");
    exit();
}

$users = array(
    "Ali" => "password1",
    "Bona" => "password2",
    "Charlie" => "password3",
    "Dede" => "password4",
    "Emon" => "password5"
);

$pesan = "";
if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username == "" && $password == "") {
        $pesan = "Username dan Password masih kosong!";
    } elseif ($username == "") {
        $pesan = "Username masih kosong!";
    } elseif ($password == "") {
        $pesan = "Password masih kosong!";
    } elseif (!array_key_exists($username, $users)) {
        $pesan = "Username tidak terdaftar!";
    } elseif ($users[$username] != $password) {
        $pesan = "Password yang dimasukkan salah!";
    } else {

        $_SESSION['login'] = 1;
        $_SESSION['username'] = $username;

        header("Location: home.php");
        exit();
    }
}

$title = "Login | Biya Florist";
include "header.php";
?>

<div class="content">
    <div class="login-wrapper">
        <div class="left-content">
            <span class="tag">
                Welcome to Biya Florist
            </span>
            <h2>
                Beautiful Flowers,
                <span class="highlight">
                    Beautiful Memories
                </span>
            </h2>
            <p>
                Selamat datang di website Biya Florist.
                Silakan login terlebih dahulu untuk
                melihat informasi florist, katalog,
                pricelist, dan kontak pemesanan.
            </p>
        </div>
        <div class="login-box">
            <h3>Masuk Akun</h3>
            <span>
                Silakan login terlebih dahulu!
            </span>
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        autocomplete="off">

                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password">
                </div>
                <button
                    type="submit"
                    name="login"
                    class="btn">
                    Login
                </button>
            </form>
            <p class="error">
                <?php echo $pesan; ?>
            </p>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>

