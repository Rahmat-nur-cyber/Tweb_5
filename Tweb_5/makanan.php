<?php
session_start();

// Proteksi supaya tidak bisa akses tanpa login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Makanan Khas</title>
</head>
<body>

<h2>HEADER — Hi, <?php echo $user; ?></h2>

<a href="dashboard.php">Dashboard</a> |
<a href="makanan.php">Makanan Khas</a> |
<a href="logout.php">Keluar</a>

<h3>Halaman Makanan Khas</h3>
<p>Ini halaman makanan khas (isi sesuai tugas Modul 4).</p>

<h2>FOOTER</h2>

</body>
</html>
