<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "techvibe";
$port = 3307;


$connection = new mysqli($host, $username, $password, $database, $port);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

