<?php
session_start();

// Proteksi halaman
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>HEADER — Hi, <?php echo $user; ?></h2>

<!-- Menu navigasi -->
<a href="dashboard.php">Dashboard</a> |
<a href="makanan.php">Makanan Khas</a> |
<a href="logout.php">Keluar</a>

<h3>Dashboard</h3>
<p>Anda telah berhasil login.</p>

<h2>FOOTER</h2>

</body>
</html>
