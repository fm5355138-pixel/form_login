<?php
$img ="back.jpeg";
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

<form method="POST" action="proses_register.php">
    <h1>CREATE NEW ACCOUNT</h1>

    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Sign Up</button>

    <p>Already Registered?<a href="index_login.php"> Log in here</a></p>
</form>

</body>
</html>
