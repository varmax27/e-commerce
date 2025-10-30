<?php
session_start();
include 'db_connect.php';



if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}


if (isset($_POST['add_cart'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];

    $id = md5($nama . $harga);
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] += 1;
    } else {
        $_SESSION['cart'][$id] = [
            'nama' => $nama,
            'harga' => $harga,
            'qty' => 1
        ];
    }

    header('Location: cart.php');
    exit();
}

if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit();
}


$cart_items = array();
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $item) {
        $row = [
            'id' => $id,
            'nama' => $item['nama'],
            'harga' => $item['harga'],
            'qty' => $item['qty'],
            'subtotal' => $item['harga'] * $item['qty']
        ];
        $cart_items[] = $row;
        $total += $row['subtotal'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="style_cart.css">
</head>

<body>
    <h2>Keranjang Belanja</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>
        <?php if (empty($cart_items)): ?>
            <tr>
                <td colspan="5">Keranjang kosong.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nama']) ?></td>
                    <td>Rp<?= number_format($item['harga']) ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>Rp<?= number_format($item['subtotal']) ?></td>
                    <td><a href="cart.php?remove=<?= $item['id'] ?>">Hapus</a></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td colspan="2"><strong>Rp<?= number_format($total) ?></strong></td>
            </tr>
        <?php endif; ?>
    </table>
    <br>
    <a href="checkout.php">Checkout</a> | <a href="index.php">Lanjut Belanja</a>
</body>

</html>