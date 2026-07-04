<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Form</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    
</head>
<body>
    <h2 id="formTitle">Employee Registration Form</h2>
    <form action="" method="post" id="employeeForm" enctype="multipart/form-data">

    <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" pattern="[A-Za-z ]+"
         title="Name should contain only letters and spaces" required>
    </div>

    <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
    </div>

    <div class="form-group">
        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" pattern="[0-9]{10}" maxlength="10"
       title="Enter a 10-digit phone number" required>
    </div>

    <div class="form-group">
        <label for="gmail">Gmail:</label>
        <input type="email" id="gmail" name="gmail" placeholder="Enter your Gmail" pattern=".+@gmail\.com"
       title="Enter a valid Gmail address" required>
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

    <div class="form-group">
        <label for="salary">Salary:</label>
        <input type="number" id="salary" name="salary"placeholder="Enter your salary" min="0" step="0.01" required>
    </div>

    <div class="form-group">
        <label for="attachment">Attachment:</label>
        <input type="file" id="attachment" name="attachment">
    </div>

    <div class="button-group">
        <input type="submit" id="submitBtn" name="submit" value="✔ Submit">
        <input type="reset" id="deleteBtn" value="🗑 Clear">
    </div>

</form>
<?php

$conn = mysqli_connect("localhost", "root", "root", "employee");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $gmail = $_POST['gmail'];
    $salary = $_POST['salary'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $role = $_POST['role'];

    // File Upload
    $attachment = "";

    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {

        $uploadDir = "uploads/";

        // Create uploads folder if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $attachment = time() . "_" . basename($_FILES["attachment"]["name"]);
        $targetFile = $uploadDir . $attachment;

        if (!move_uploaded_file($_FILES["attachment"]["tmp_name"], $targetFile)) {
            echo "<p>File upload failed.</p>";
        }
    }

    // Insert data into database
    $sql = "INSERT INTO employee
            (name, password, phone, gmail, salary, gender, department, role, attachment)
            VALUES
            ('$name', '$password', '$phone', '$gmail', '$salary', '$gender', '$department', '$role', '$attachment')";

    if (mysqli_query($conn, $sql)) {
        echo "<p class='success'>Employee record inserted successfully.</p>";
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
}

// Display employee records
$sql = "SELECT * FROM employee";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    echo "<h2>Employee Records</h2>";
    echo "<a href='export.php'>
        <button type='button'>📥 Export to Excel</button>
      </a><br><br>";

    echo "<table id='employeeTable' border='1' cellpadding='18' cellspacing='0'>";

echo "<thead>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Gmail</th>
        <th>Salary</th>
        <th>Gender</th>
        <th>Department</th>
        <th>Role</th>
        <th>Attachment</th>
        <th>Actions</th>
      </tr>";
echo "</thead>";

echo "<tbody>";

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr>";

    echo "<td>".$row['id']."</td>";
    echo "<td><a href='profile.php?id=".$row['id']."' style='color:red;text-decoration:underline;'>".$row['name']."</a></td>";
    echo "<td>".$row['phone']."</td>";
    echo "<td>".$row['gmail']."</td>";
    echo "<td>".$row['salary']."</td>";
    echo "<td>".$row['gender']."</td>";
    echo "<td>".$row['department']."</td>";
    echo "<td>".$row['role']."</td>";

    if (!empty($row['attachment'])) {
        echo "<td><a href='uploads/".$row['attachment']."' target='_blank'>View File</a></td>";
    } else {
        echo "<td>No File</td>";
    }

    echo "<td>
            <a href='edit.php?id=".$row['id']."'>Edit</a> |
            <a href='delete.php?id=".$row['id']."'>Delete</a>
        </td>";

    echo "</tr>";
}

echo "</tbody>";
echo "</table>";

} else {
    echo "<p>No records found.</p>";
}

mysqli_close($conn);

?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script src="script.js"></script>
</body>
</html>