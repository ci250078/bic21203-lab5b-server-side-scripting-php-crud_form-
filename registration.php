
<!DOCTYPE html>
<html lang="en">
<head>
   <title>Registration Form</title>
</head>
<body>

<h2>Registration Form</h2>

<form method="POST" action="">

Matric:
<input type="text" name="matric" required>
<br><br>

Name:
<input type="text" name="name" required>
<br><br>

Password:
<input type="password" name="password" required>
<br><br>

Role:
<select name="role" required>
<option value="">Please select</option>
<option value="lecturer">Lecturer</option>
<option value="student">Student</option>
</select>
<br><br>

<input type="submit" name="submit" value="Submit">

</form>

<?php

if (isset($_POST['submit'])) {

    $conn = new mysqli("localhost", "root", "", "Lab_5b");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
  }

$matric = $_POST['matric'];
$name = $_POST['name'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];


$sql = "INSERT INTO users(matric, name, password, role)
        VALUE (?,?,?,?)";

  $stmt = $conn->prepare($sql);
   $stmt->bind_param("ssss", $matric, $name, $password, $role);

    if ($stmt->execute()) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $stmt->error;

       }

    $stmt->close();
    $conn->close();
}

?>

</body>
</html>





















