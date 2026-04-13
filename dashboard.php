<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header('Location: index_login.php');
    exit;
}
$img = "back.jpeg";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-image: url('<?php echo $img; ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        
        .container {
            background: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .container a {
            color: #ff4b2b;
            text-decoration: none;
            font-weight: bold;
        }
    </style> </head> <body>
    <div class="container">
        <h2>Dashboard</h2>
        <p>Selamat datang, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>!</p>
        <p>Anda sudah login.</p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>