<?php
require_once 'db_connect.php';

$id = $_GET['id'];

// Handle the update FIRST, if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $updateStmt = $connection->prepare("UPDATE employees SET name = ?, email = ?, department = ? WHERE id = ?");
    $updateStmt->bind_param("sssi", $name, $email, $department, $id);
    $updateStmt->execute();

    echo "Employee updated successfully!<br>";
}

// THEN fetch the current (possibly just-updated) data to pre-fill the form
$stmt = $connection->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();
?>

<form method="POST" action="update.php?id=<?php echo $id; ?>">
    Name: <input type="text" name="name" value="<?php echo $employee['name']; ?>"><br>
    Email: <input type="email" name="email" value="<?php echo $employee['email']; ?>"><br>
    Department: <input type="text" name="department" value="<?php echo $employee['department']; ?>"><br>
    <input type="submit" value="Update Employee">
</form>