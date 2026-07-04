<?php

$conn = mysqli_connect("localhost","root","root","employee");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=EmployeeRecords.xls");

echo "ID\tName\tPhone\tGmail\tSalary\tGender\tDepartment\tRole\n";

$sql = "SELECT * FROM employee";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{
    echo $row['id']."\t";
    echo $row['name']."\t";
    echo $row['phone']."\t";
    echo $row['gmail']."\t";
    echo $row['salary']."\t";
    echo $row['gender']."\t";
    echo $row['department']."\t";
    echo $row['role']."\n";
}

mysqli_close($conn);
?>