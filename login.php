
<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $conn = mysqli_connect("localhost", "root", "", "Lab_5b");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

 if (password_verify($password, $user['password'])) {

            $_SESSION['matric'] = $user['matric'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: display.php");
            exit();

        } else {
            $error = "Wrong username or password, please try  again.";
        }

    } else {
        $error = "Wrong username or password, please try again.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>

<body>

<h2>Login Form</h2>

<form method="POST" action="">

    Matric:
    <input type="text" name="matric" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <input type="submit" value="Login">

</form>

<?php if ($error != "") { ?>
    <p style="color:black;">
        Wrong username or password,
        try <a href="login.php">login</a> again.
    </p>
<?php } ?>

<br>

<a href="registration.php">Register</a> here if you have not.

</body>
</html>
