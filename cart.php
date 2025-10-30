<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang - Mini E-Commerce</title>
  <link rel="stylesheet" href="style.css">
  <script>
    function loadCart() {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      let cartTable = document.getElementById("cart-items");
      let total = 0;

      cartTable.innerHTML = "";
      cart.forEach((item, index) => {
        total += item.price;
        cartTable.innerHTML += `
          <tr>
            <td>${item.product}</td>
            <td>Rp ${item.price.toLocaleString()}</td>
            <td><button onclick="removeItem(${index})">Hapus</button></td>
          </tr>`;
      });

      document.getElementById("total").innerText = "Rp " + total.toLocaleString();
    }

    function removeItem(index) {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      cart.splice(index, 1);
      localStorage.setItem("cart", JSON.stringify(cart));
      loadCart();
    }

    function checkout() {
      window.location.href = "checkout.php";
    }

    window.onload = loadCart;
  </script>
</head>
<body>
  <header>
    <h1>Keranjang Belanja</h1>
    <nav>
      <a href="index.php">Home</a>
      <?php if (isset($_SESSION['username'])): ?>
          <a href="checkout.php">Checkout</a>
          <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
      <?php else: ?>
          <a href="register.php">Register</a>
          <a href="login.php">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <main>
    <table class="cart-table">
      <thead>
        <tr>
          <th>Produk</th>
          <th>Harga</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="cart-items"></tbody>
    </table>
    <h3>Total: <span id="total">Rp 0</span></h3>
    <button onclick="checkout()">Checkout</button>
  </main>
</body>
</html>
