<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "ben-el";

// Create database connection
$conn = new mysqli($host, $username, $password, $database);

// Check if connection was successful
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

?>
