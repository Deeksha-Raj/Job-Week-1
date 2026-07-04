<?php

$conn = mysqli_connect("localhost","root","root","employee");

$id = $_GET['id'];

$sql = "DELETE FROM employee WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location: emp.php");

?>