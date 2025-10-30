<?php
session_start();
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>E-Commerce</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>


    <header>
        <div class="logo">e-commercs</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="produk.php">Produk</a>
            <a href="login.php">login</a>
            <a href="register.php">register</a>
            <a href="logout.php">logout</a>
            <a href="cart.php">🛒</a>
        </nav>
    </header>

    <div class="categories">
        <h2>selamat datang di toko kami</h2>
    </div>
</body>

</html>