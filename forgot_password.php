<?php
include 'config.php';

// Cek apakah data sudah dikirim dari form
if (isset($_POST['old_password']) && isset($_POST['new_password'])) {
    
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];

    // 1. Cek apakah password lama ada di database
    // Kita mencari user yang password-nya sama dengan yang diinput di "Old Password"
    $query_cek = "SELECT * FROM users WHERE password = '$old_pass'";
    $hasil_cek = mysqli_query($conn, $query_cek);

    if (mysqli_num_rows($hasil_cek) > 0) {
        // 2. Jika ketemu, update password lama menjadi password baru
        $query_update = "UPDATE users SET password = '$new_pass' WHERE password = '$old_pass'";
        $update = mysqli_query($conn, $query_update);
        
        if ($update) {
            echo "<script>alert('Password berhasil diperbarui!'); window.location='index_login.php';</script>";
        } else {
            echo "Gagal mengupdate: " . mysqli_error($conn);
        }
    } else {
        // Jika tidak ada satu pun user yang punya password tersebut
        echo "<script>alert('Password lama salah atau tidak ditemukan!'); window.location='forgot_password.php';</script>";
    }
}
?>