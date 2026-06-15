<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo isset($title) ? $title : "Biya Florist"; ?>
    </title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Montserrat:wght@400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="card">
        <div class="header">
            <div class="brand">
                <h1>Biya Florist</h1>
                <p>Nganjuk • Jawa Timur</p>
            </div>
            <div class="header-right">
                <?php
                if (isset($_SESSION['username'])) {
                    echo "Halo, " . $_SESSION['username'];
                } else {
                    echo "Florist Aesthetic";
                }
                ?>
            </div>
        </div>