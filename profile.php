<?php
$conn = mysqli_connect("localhost", "root", "root", "employee");

$id = $_GET['id'];

$sql = "SELECT * FROM employee WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Profile</title>
</head>
<body>

<h2>Employee Profile</h2>

<p><b>ID:</b> <?php echo $row['id']; ?></p>
<p><b>Name:</b> <?php echo $row['name']; ?></p>
<p><b>Phone:</b> <?php echo $row['phone']; ?></p>
<p><b>Gmail:</b> <?php echo $row['gmail']; ?></p>
<p><b>Salary:</b> <?php echo $row['salary']; ?></p>
<p><b>Gender:</b> <?php echo $row['gender']; ?></p>
<p><b>Department:</b> <?php echo $row['department']; ?></p>
<p><b>Role:</b> <?php echo $row['role']; ?></p>

<?php
if (!empty($row['attachment'])) {
    echo "<p><b>Attachment:</b> <a href='uploads/".$row['attachment']."' target='_blank'>View File</a></p>";
}
?>

</body>
</html>

<?php
}
mysqli_close($conn);
?>