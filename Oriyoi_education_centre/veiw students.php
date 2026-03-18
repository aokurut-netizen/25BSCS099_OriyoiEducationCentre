<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Students List</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Course</th>
</tr>

<?php
$q=mysqli_query($conn,"SELECT * FROM students");
while($row=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['course']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>