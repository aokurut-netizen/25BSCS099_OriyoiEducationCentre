<!DOCTYPE html>
<html>
<head>
    <title>Oriyoi Education Centre P.S - Login</title>
    <link rel="stylesheet" href="style.css">
    <p style="text-align:center; color:gray;">We strive for excellence</p>
</head>

<body>

    <!-- School Header -->
    <h1>Oriyoi Education Centre P.S</h1>
    <p><i>"We strive for excellence"</i></p>
    <p>Tel: 0782422090 | 0744177207</p>

    <!-- Login Box -->
    <div class="container">
        <h2>Login</h2>

        <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="Enter Username" required>
            
            <input type="password" name="password" placeholder="Enter Password" required>
            
            <button type="submit">Login</button>
        </form>

        <br>
        <a href="register.php">Create Account</a>
    </div>

</body>
</html>