<?php
session_start();
include 'config.php';

if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Mengambil data user dari database berdasarkan username
    $query  = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    $user   = mysqli_fetch_assoc($result);

    if ($user) {
        // mengecek apakah password yang diinput sama dengan password di database
        if ($password === $user['password']) {
            // Jika benar, simpan session dan masuk ke dashboard
            $_SESSION['username'] = $user['username'];
            echo "<script>alert('Login Success!'); window.location='dashboard.php';</script>";
        } else {
            // Jika username ada, tapi password salah
            echo "<script>alert('Password salah!'); window.location='index_login.php';</script>";
        }
    } else {
        // Jika username tidak ada,Tapi ada di database
        echo "<script>alert('Username tidak ditemukan!'); window.location='index_login.php';</script>";
    }
}
?>