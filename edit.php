<?php
$conn = mysqli_connect("localhost", "root", "root", "employee");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Update employee
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $gmail = $_POST['gmail'];
    $salary = $_POST['salary'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $role = $_POST['role'];

    $sql = "UPDATE employee
            SET
            name='$name',
            phone='$phone',
            gmail='$gmail',
            salary='$salary',
            gender='$gender',
            department='$department',
            role='$role'
            WHERE id='$id'";

    if(mysqli_query($conn,$sql)){
        header("Location: emp.php");
        exit();
    }
    else{
        echo "Error: ".mysqli_error($conn);
    }
}

// Fetch employee details
$id = $_GET['id'];

$sql = "SELECT * FROM employee WHERE id='$id'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Employee</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f2f2f2;
}

.container{
    width:500px;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

input,select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
}

input[type=radio]{
    width:auto;
}

button{
    background:green;
    color:white;
    padding:10px 20px;
    border:none;
    cursor:pointer;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Employee</h2>

<form method="post">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Name</label>

<input
type="text"
name="name"
value="<?php echo $row['name']; ?>"
pattern="[A-Za-z ]+"
title="Name should contain only letters and spaces"
required>

<label>Phone</label>

<input
type="tel"
name="phone"
value="<?php echo $row['phone']; ?>"
pattern="[0-9]{10}"
maxlength="10"
title="Enter a valid 10-digit phone number"
required>

<label>Gmail</label>

<input
type="email"
name="gmail"
value="<?php echo $row['gmail']; ?>"
pattern=".+@gmail\.com"
title="Enter a valid Gmail address"
required>

<label>Salary</label>

<input
type="number"
name="salary"
value="<?php echo $row['salary']; ?>"
min="0"
step="0.01"
required>

<label>Gender</label><br>

<input
type="radio"
name="gender"
value="male"
<?php if($row['gender']=="male") echo "checked"; ?>>
Male

<input
type="radio"
name="gender"
value="female"
<?php if($row['gender']=="female") echo "checked"; ?>>
Female

<br><br>

<label>Department</label>

<input
type="text"
name="department"
value="<?php echo $row['department']; ?>"
pattern="[A-Za-z ]+"
title="Department should contain only letters"
required>

<label>Role</label>

<select name="role">

<option value="manager"
<?php if($row['role']=="manager") echo "selected"; ?>>
Manager
</option>

<option value="developer"
<?php if($row['role']=="developer") echo "selected"; ?>>
Developer
</option>

<option value="designer"
<?php if($row['role']=="designer") echo "selected"; ?>>
Designer
</option>

</select>

<button type="submit" name="update">Update Employee</button>

</form>

</div>

</body>
</html>