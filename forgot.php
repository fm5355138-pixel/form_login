<?php
$img = "back.jpeg";
?>

<!DOCTYPE html>
<head>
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
        }
    </style>
</head>

<body>
        <form method="POST" action="forgot_password.php">
            <h1>Update Password</h1>
                <input type="password" name="old_password" placeholder="Old Password" required>
                <input type="password" name="new_password" placeholder="New Password" required>
            <button type="submit" href="index_login.php">Change Your Password</button>
        </form>
    </div>
</body>
</html>