<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Oriyoi Education Centre</h2>
<p style="text-align:center;">We strive for excellence</p>

<div style="text-align:center;">
    <a href="add_student.php">Add Student</a>
    <a href="view_students.php">View Students</a>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>