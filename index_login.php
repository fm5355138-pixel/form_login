<?php
$img = "back.jpeg";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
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

<form method="POST" action="proses_login.php">
    <h1>LOGIN</h1>

    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>

    <div class="checkbox-group">
        <label>
            <input type="checkbox" name="remember">
            Remember me
        </label>
            <a href="forgot.php">Forgot Password?</a>
    </div>

    <button type="submit">Log In</button>

    <p>Don't have an account yet? <a href="register.php"> Sign Up </a></p>
</form>

</body>
</html>
