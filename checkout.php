<?php
session_start();
include "db.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$success = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_user = $_SESSION['id_user'];
    $name    = mysqli_real_escape_string($koneksi, $_POST['name']);
    $address = mysqli_real_escape_string($koneksi, $_POST['address']);
    $phone   = mysqli_real_escape_string($koneksi, $_POST['phone']);
    $total   = floatval($_POST['total']);
    $cart    = json_decode($_POST['cart_json'], true); // ambil data produk dari hidden input

    // simpan ke tabel orders
    $sql = "INSERT INTO orders (id_user, name, address, phone, total) 
            VALUES ('$id_user','$name','$address','$phone','$total')";
    if (mysqli_query($koneksi, $sql)) {
        $order_id = mysqli_insert_id($koneksi);

        // simpan item ke order_items
        foreach ($cart as $item) {
            $product = mysqli_real_escape_string($koneksi, $item['product']);
            $price   = floatval($item['price']);
            $qty     = isset($item['quantity']) ? intval($item['quantity']) : 1;

            // cari id_product berdasarkan nama
            $res = mysqli_query($koneksi, "SELECT id_product FROM products WHERE name='$product' LIMIT 1");
            if ($row = mysqli_fetch_assoc($res)) {
                $id_product = $row['id_product'];
            } else {
                // kalau belum ada di tabel products, insert dummy
                mysqli_query($koneksi, "INSERT INTO products (name, price, description) VALUES ('$product','$price','')");
                $id_product = mysqli_insert_id($koneksi);
            }

            mysqli_query($koneksi, "INSERT INTO order_items (id_order, id_product, quantity, price) 
                                    VALUES ('$order_id','$id_product','$qty','$price')");
        }

        $success = "Pesanan berhasil disimpan! Terima kasih $name.";
        echo "<script>localStorage.removeItem('cart');</script>";
    } else {
        $success = "Gagal simpan pesanan: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <link rel="stylesheet" href="style.css">
  <script>
    function loadCheckout() {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      let totalHarga = 0;
      let totalBarang = cart.length;
      let list = "";

      cart.forEach(item => {
        totalHarga += item.price;
        list += `<li>${item.product} - Rp ${item.price.toLocaleString()}</li>`;
      });

      document.getElementById("list-produk").innerHTML = list;
      document.getElementById("total-barang").innerText = totalBarang;
      document.getElementById("total-harga").innerText = "Rp " + totalHarga.toLocaleString();
      document.getElementById("totalInput").value = totalHarga;
      document.getElementById("cartInput").value = JSON.stringify(cart);
    }
    window.onload = loadCheckout;
  </script>
</head>
<body>
  <div class="checkout-container">
    <h2>Checkout</h2>

    <?php if ($success): ?>
      <p style="color:lime; font-weight:bold;"><?= $success ?></p>
      <a href="index.php" style="color:white;">← Kembali ke Home</a>
    <?php else: ?>
      <h3>Ringkasan Belanja</h3>
      <ul id="list-produk"></ul>
      <p>Total Barang: <span id="total-barang">0</span></p>
      <p>Total Harga: <span id="total-harga">Rp 0</span></p>

      <form method="post">
        <label>Nama Lengkap:</label>
        <input type="text" name="name" required>

        <label>Alamat:</label>
        <textarea name="address" required></textarea>

        <label>Nomor HP:</label>
        <input type="text" name="phone" required>

        <input type="hidden" name="total" id="totalInput">
        <input type="hidden" name="cart_json" id="cartInput">
        <button type="submit">Bayar Sekarang</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
