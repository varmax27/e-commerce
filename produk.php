    <?php
    session_start();
    include 'db_connect.php';
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="product.css">  
    </head>

    <body>


        <header>
            <div class="logo">e-commercs</div>
            <nav>
                <a href="index.php">Home</a>
                <a href="cart.php">🛒</a>

            </nav>
        </header>

            <div class="product-card">
                <img src="img/OIP (1).webp" alt="celana angel">
                <h3>celana angel</h3>
                <p>Rp 250.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="sneakers">
                    <input type="hidden" name="harga" value="250000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
               
            </div>
        </div>

        <div class="products">
            <div class="product-card">
                <img src="img/OIP (1).jpg" alt="akun ff">
                <h3>akun ff</h3>
                <p>Rp 150.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="jaket">
                    <input type="hidden" name="harga" value="150000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
               
            </div>

            <div class="product-card">
                <img src="img/jaket.jpg" alt="jaket">
                <h3>jaket</h3>
                <p>Rp 75.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="kaos">
                    <input type="hidden" name="harga" value="75000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
               
            </div>

            <div class="product-card">
                <img src="img/OIP (2).webp" alt="akun ff">
                <h3>akun ff</h3>
                <p>Rp 250.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="sneakers">
                    <input type="hidden" name="harga" value="250000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                
            </div>
        </div>


        <div class="products">
            <div class="product-card">
                <img src="img/jaket.jpg" alt="jaket">
                <h3>jaket</h3>
                <p>Rp 150.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="jaket">
                    <input type="hidden" name="harga" value="150000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
               
            </div>

            <div class="product-card">
                <img src="img/kaos.jpg" alt="kaos">
                <h3>kaos</h3>
                <p>Rp 75.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="kaos">
                    <input type="hidden" name="harga" value="75000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
               
            </div>

            <div class="product-card">
                <img src="img/sneakers.jpg" alt="sneakers">
                <h3>sneakers</h3>
                <p>Rp 250.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="sneakers">
                    <input type="hidden" name="harga" value="250000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
               
            </div>
        </div>

        <div class="products">
            <div class="product-card">
                <img src="img/jaket.jpg" alt="jaket">
                <h3>jaket</h3>
                <p>Rp 150.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="jaket">
                    <input type="hidden" name="harga" value="150000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                >
            </div>

        </div>


    </body>

    </html>