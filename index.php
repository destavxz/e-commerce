<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JUAL SPAREPART MOTOR</title>
  <link rel="stylesheet" href="style.css">
  <script>
    function addToCart(product, price) {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];

      // simpan data dengan key jelas
      cart.push({
        product: product,
        price: parseInt(price)
      });

      localStorage.setItem("cart", JSON.stringify(cart));
      alert(product + " ditambahkan ke keranjang!");
    }
  </script>
</head>
<body>
  <header>
    <h1 style="color: white;">DESTA GARAGE</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="register.php">Register</a>
      <a href="cart.php">Keranjang</a>
      <?php 
      session_start(); 
      if (isset($_SESSION['id_user'])): ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <main>
    <h2 style="color: black;">Produk</h2>

    <!-- Produk baris 1 -->
    <div class="products">
      <div class="product-card">
        <img src="img/download (1).jpg" alt="Produk 1">
        <h3 style="color: black;">Produk 1</h3>
        <p style="color: black;">Rp 1.500.000</p>
        <button onclick="addToCart('Produk 1', 1500000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/download.jpg" alt="Produk 2">
        <h3 style="color: black;">Produk 2</h3>
        <p style="color: black;">Rp 500.000</p>
        <button onclick="addToCart('Produk 2', 500000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/download (3).jpg" alt="Produk 3">
        <h3 style="color: black;">Produk 3</h3>
        <p style="color: black;">Rp 1.200.000</p>
        <button onclick="addToCart('Produk 3', 1200000)">Tambah ke Keranjang</button>
      </div>
    </div>

    <!-- Produk baris 2 -->
    <div class="products">
      <div class="product-card">
        <img src="img/download (4).jpg" alt="Produk 4">
        <h3 style="color: black;">Produk 4</h3>
        <p style="color: black;">Rp 1.200.000</p>
        <button onclick="addToCart('Produk 4', 1200000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/cbd13eddf82d8bb79a72c89e1aa6c839.jpg" alt="Produk 5">
        <h3 style="color: black;">Produk 5</h3>
        <p style="color: black;">Rp 450.000</p>
        <button onclick="addToCart('Produk 5', 450000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/download 0.jpg" alt="Produk 6">
        <h3 style="color: black;">Produk 6</h3>
        <p style="color: black;">Rp 500.000</p>
        <button onclick="addToCart('Produk 6', 500000)">Tambah ke Keranjang</button>
      </div>
    </div>

    <!-- Produk baris 3 -->
    <div class="products">
      <div class="product-card">
        <img src="img/download 9.jpg" alt="Produk 7">
        <h3 style="color: black;">Produk 7</h3>
        <p style="color: black;">Rp 200.000</p>
        <button onclick="addToCart('Produk 7', 200000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/bokir.jpg" alt="Produk 8">
        <h3 style="color: black;">Produk 8</h3>
        <p style="color: black;">Rp 370.000</p>
        <button onclick="addToCart('Produk 8', 370000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/rasya.jpg" alt="Produk 9">
        <h3 style="color: black;">Produk 9</h3>
        <p style="color: black;">Rp 150.000</p>
        <button onclick="addToCart('Produk 9', 150000)">Tambah ke Keranjang</button>
      </div>
      <div class="product-card">
        <img src="img/wong tulus.jpg" alt="Produk 10">
        <h3 style="color: black;">Produk 10</h3>
        <p style="color: black;">Rp 1.850.000</p>
        <button onclick="addToCart('Produk 10', 1850000)">Tambah ke Keranjang</button>
      </div>
    </div>
  </main>
</body>
</html>
