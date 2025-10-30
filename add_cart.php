<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_POST['nama']) && isset($_POST['harga'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];


    if (isset($_SESSION['cart'][$nama])) {
        $_SESSION['cart'][$nama]['qty'] += 1;
    } else {
        $_SESSION['cart'][$nama] = [
            'nama' => $nama,
            'harga' => $harga,
            'qty' => 1
        ];
    }
    header('Location: cart.php');
    exit();
}


header('Location: produk.php');
exit();
