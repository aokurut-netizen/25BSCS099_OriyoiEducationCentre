<?php
session_start();
include 'db.php';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get user input
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    // SQL query
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    // Check if user exists
    if ($result->num_rows > 0) {

        // Store session
        $_SESSION['username'] = $username;

        // Redirect to dashboard
        header("Location: dashboard.php");
        exit();

    } else {
        echo "<h3 style='color:red; text-align:center;'>Invalid Username or Password</h3>";
        echo "<p style='text-align:center;'><a href='index.php'>Try Again</a></p>";
    }
}
?>