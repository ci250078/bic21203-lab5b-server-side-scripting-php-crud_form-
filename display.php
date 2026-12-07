

<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "Lab_5b");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve users
$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Display Users Information</title>
</head>

<body>

<h2>Users List</h2>

<table border="1" cellpadding="5">

<tr>
    <th>Matric</th>
    <th>Name</th>
    <th>Level</th>
    <th>Action</th>
</tr>

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
    <td><?php echo htmlspecialchars($row['matric']); ?></td>

    <td><?php echo htmlspecialchars($row['name']); ?></td>

    <td><?php echo htmlspecialchars($row['role']); ?></td>

    <td>
        <a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">Update</a>

        <a href="delete.php?matric=<?php echo urlencode($row['matric']); ?>"
           onclick="return confirm('Are you sure with this?');">Delete</a>
    </td>
</tr>

<?php
    }

} else {
    echo "<tr><td colspan='4'>No records found</td></tr>";
}

mysqli_close($conn);
?>

</table>

</body>
</html>
