<?php
require_once 'db_connect.php';

$id = $_GET['id'];

$deleteStmt = $connection->prepare("DELETE FROM employees WHERE id = ?");
$deleteStmt->bind_param("i", $id);
$deleteStmt->execute();

header('Location: index.php');
exit();
?>