<?php
session_start();

// Data akun yang diizinkan login
$akun = [
    "Admin" => "pass@admiN1",
    "Anita" => "pass@anitA2",
    "Sapta" => "pass@saptA3",
    "rahmat" => "pass@saya"   // ganti dengan akunmu sendiri
];

$pesan = "";

// Jika tombol login ditekan
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(isset($akun[$username])) {
        if($akun[$username] == $password) {
            $_SESSION['user'] = $username;
            header("Location: dashboard.php");
            exit;
        } else {
            $pesan = "Password yang dimasukkan salah";
        }
    } else {
        $pesan = "Username tidak terdaftar";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>HEADER</h2>

<h3>Login</h3>

<form method="POST">
    <p style="color:red;"><?php echo $pesan; ?></p>
    Username: <br>
    <input type="text" name="username" required><br><br>

    Password: <br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>

<h2>FOOTER</h2>

</body>
</html>
