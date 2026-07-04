<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Form</title>
    <link rel="stylesheet" href="stylesss.css">
</head>
<body>
    <h2 id="formTitle">Employee Registration Form</h2>
    <form action="" method="post" id="employeeForm">

    <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>
    </div>

    <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
    </div>

    <div class="form-group">
        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone" placeholder="Enter your phone number" required>
    </div>

    <div class="form-group">
        <label>Gender:</label>
        <input type="radio" id="male" name="gender" value="male" required>
        <label for="male">Male</label>

        <input type="radio" id="female" name="gender" value="female" required>
        <label for="female">Female</label>
    </div>

    <div class="form-group">
        <label for="department">Department:</label>
        <input type="text" id="department" name="department" placeholder="Enter your department" required>
    </div>

    <div class="form-group">
        <label for="role">Role:</label>
        <select id="role" name="role" required>
            <option value="manager">Manager</option>
            <option value="developer">Developer</option>
            <option value="designer">Designer</option>
        </select>
    </div>

    <div class="button-group">
        <input type="submit" id="submitBtn" name="submit" value="✔ Submit">
        <input type="reset" id="deleteBtn" value="🗑 Clear">
    </div>

</form>
<?php
$conn=mysqli_connect("localhost","root","root","employee");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];     
    $role = $_POST['role']; 

    $sql = "INSERT INTO employee(name, password, phone, gender, department, role)
            VALUES ('$name', '$password', '$phone', '$gender', '$department', '$role')";

    if (mysqli_query($conn, $sql)) {
        echo "<p class='success'>Employee record inserted successfully.</p>";
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }

}
mysqli_close($conn);
?>
</body>
</html>