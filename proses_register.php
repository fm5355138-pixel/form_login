<?php
include 'config.php';

// Ambil data langsung tanpa dipotong 15 karakter
$username = $_POST['username'];
$email    = $_POST['email'];
$password = $_POST['password'];

// Cek kosong
if (empty($username) || empty($email) || empty($password)) {
    echo "<script>alert('Semua field harus diisi!'); window.location='register.php';</script>";
    exit;
}

// Cek duplikat username atau email
$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Username atau Email sudah terdaftar!'); window.location='register.php';</script>";
} else {
    // Proses Simpan
    $insert = mysqli_query($conn, "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')");

    if($insert){
        echo "<script>alert('Register berhasil!'); window.location='index_login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>