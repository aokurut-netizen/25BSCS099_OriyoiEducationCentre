<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Student</h2>

<form method="POST">
Name: <input type="text" name="name"><br><br>
Course: <input type="text" name="course"><br><br>
<input type="submit" name="save" value="Save">
</form>

<?php
if(isset($_POST['save'])){
    $name=$_POST['name'];
    $course=$_POST['course'];

    mysqli_query($conn,"INSERT INTO students(name,course) VALUES('$name','$course')");
    echo "<p style='text-align:center;color:green;'>Student added successfully</p>";
}
?>

</body>
</html>