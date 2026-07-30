<?php 

$host = "localhost";
$username = "root";
$password = "";
$port = 3307;

$connection = new mysqli($host, $username, $password,"", $port);

if ($connection->connect_error) {
  die ("Connection failed: " . $connection->connect_error);
}

echo "Connected to MySQL server successfully!";

$sql = "CREATE DATABASE IF NOT EXISTS techvibe";

if ($connection->query($sql) === TRUE) {
    echo "Database created successfully or already exists.<br>";
} else {
    echo "Error creating database: " . $connection->error . "<br>";
}

$connection->select_db("techvibe");

$sql2 = "CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    department VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($connection->query($sql2) === TRUE) {
    echo "<br>Table created successfully or already exists.";
} else {
    echo "<br>Error creating table: " . $connection->error;
}