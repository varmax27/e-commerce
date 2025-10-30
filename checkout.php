<?php
session_start();
include 'db_connect.php';

// Ambil data keranjang
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$total = 0;
foreach ($cart as $item) {
    $total += $item['harga'] * $item['qty'];
}

// Proses checkout
if (isset($_POST['checkout'])) {
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');

    if (empty($nama) || empty($alamat) || empty($telepon)) {
        $pesan = "Semua field harus diisi.";
    } elseif (empty($cart)) {
        $pesan = "Keranjang kosong, tidak dapat checkout.";
    } else {
        // mulai transaksi
        $conn->begin_transaction();
        try {
            // jika user login, pakai id_user dari session (sesuaikan key jika berbeda)
            $id_user = isset($_SESSION['user']['id_user']) ? (int)$_SESSION['user']['id_user'] : null;
            $total_price = 0;
            foreach ($cart as $c) {
                $total_price += $c['harga'] * $c['qty'];
            }

            // insert ke tabel orders (handle id_user null)
            if ($id_user === null) {
                $stmt = $conn->prepare("INSERT INTO orders (id_user, total_price, order_date) VALUES (NULL, ?, NOW())");
                $stmt->bind_param("d", $total_price);
            } else {
                $stmt = $conn->prepare("INSERT INTO orders (id_user, total_price, order_date) VALUES (?, ?, NOW())");
                $stmt->bind_param("id", $id_user, $total_price);
            }
            $stmt->execute();
            $order_id = $conn->insert_id;
            $stmt->close();

            // siapkan statement lookup product id dan insert order_items
            $lookup = $conn->prepare("SELECT id_product FROM products WHERE name = ? LIMIT 1");
            $insert_item_with_prod = $conn->prepare("INSERT INTO order_items (id_order, id_product, quantity, price) VALUES (?, ?, ?, ?)");
            $insert_item_no_prod = $conn->prepare("INSERT INTO order_items (id_order, id_product, quantity, price) VALUES (?, NULL, ?, ?)");

            foreach ($cart as $id => $item) {
                $nama_produk = $item['nama'];
                $qty = (int)$item['qty'];
                $harga = (float)$item['harga'];

                // coba cari id_product berdasarkan nama (jika ada)
                $lookup->bind_param("s", $nama_produk);
                $lookup->execute();
                $res = $lookup->get_result();
                $prod = $res->fetch_assoc();
                $res->free();

                if ($prod && isset($prod['id_product'])) {
                    $id_product = (int)$prod['id_product'];
                    $insert_item_with_prod->bind_param("iiid", $order_id, $id_product, $qty, $harga);
                    $insert_item_with_prod->execute();
                } else {
                    // jika tidak ada product di tabel products, simpan dengan id_product = NULL
                    $insert_item_no_prod->bind_param("iid", $order_id, $qty, $harga);
                    $insert_item_no_prod->execute();
                }
            }

            // tutup statement
            $lookup->close();
            $insert_item_with_prod->close();
            $insert_item_no_prod->close();

            // commit
            $conn->commit();

            // kosongkan keranjang dan beri pesan sukses
            $_SESSION['cart'] = array();
            $pesan = "Checkout berhasil! Nomor pesanan: " . $order_id;

        } catch (Exception $e) {
            $conn->rollback();
            // log error pada server jika perlu
            $pesan = "Terjadi kesalahan saat memproses checkout: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="style_checkout.css">
</head>

<body>
    <h2>Checkout</h2>
    <?php if (!empty($cart)): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
            <?php foreach ($cart as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nama']) ?></td>
                    <td>Rp<?= number_format($item['harga']) ?></td>
                    <td><?= (int)$item['qty'] ?></td>
                    <td>Rp<?= number_format($item['harga'] * $item['qty']) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong>Rp<?= number_format($total) ?></strong></td>
            </tr>
        </table>
        <br>
        <form method="post">
            <label>Nama:</label><br>
            <input type="text" name="nama" required><br>
            <label>Alamat:</label><br>
            <textarea name="alamat" required></textarea><br>
            <label>Telepon:</label><br>
            <input type="text" name="telepon" required><br><br>
            <button type="submit" name="checkout">Konfirmasi Checkout</button>
        </form>
    <?php else: ?>
        <p>Keranjang kosong. <a href="index.php">Belanja dulu</a></p>
    <?php endif; ?>
    <?php if (isset($pesan)): ?>
        <p style="color:green;"><strong><?= htmlspecialchars($pesan) ?></strong></p>
    <?php endif; ?>
</body>

</html>