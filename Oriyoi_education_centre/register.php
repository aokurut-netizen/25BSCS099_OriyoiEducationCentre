<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    // Check if user already exists
    $check = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        echo "<p style='color:red; text-align:center;'>Username already exists</p>";
    } else {

        // Insert new user
        $sql = "INSERT INTO users (username, password) VALUES ('$username','$password')";

        if ($conn->query($sql)) {
            echo "<p style='color:green; text-align:center;'>Registration successful</p>";
            echo "<p style='text-align:center;'><a href='index.php'>Go to Login</a></p>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Tororo Education Centre P.S</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1>Tororo Education Centre P.S</h1>
<p><i>"We strive for excellence"</i></p>

<div class="container">
    <h2>Create Account</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Register</button>
    </form>

    <br>
    <a href="index.php">Back to Login</a>
</div>

</body>
</html>