<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $myQuery = $connection->prepare("INSERT INTO employees (name, email, department) VALUES (?, ?, ?)");
    $myQuery->bind_param("sss", $name, $email, $department);
    $myQuery->execute();

    echo "Employee added successfully!";
}
?>

<form method="POST" action="create.php">
    Name: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    Department: <input type="text" name="department"><br>
    <input type="submit" value="Add Employee">
</form>