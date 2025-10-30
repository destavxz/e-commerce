<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = htmlspecialchars($_POST['name']);
    $address = htmlspecialchars($_POST['address']);
    $phone   = htmlspecialchars($_POST['phone']);
    $total   = htmlspecialchars($_POST['total']);

    echo "<h2>Terima kasih, $name!</h2>";
    echo "<p>Pesanan anda sedang diproses.</p>";
    echo "<p>Total belanja: Rp " . number_format($total, 0, ',', '.') . "</p>";
    echo "<a href='index.php'>Kembali ke Home</a>";
}
?>
