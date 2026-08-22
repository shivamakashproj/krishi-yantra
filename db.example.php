<?php

// Database configuration example
// Copy this file to db.php and enter your own credentials.

$host = "localhost";
$username = "root";
$password = "";
$database = "krishi_yantra";

// Create database connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set UTF-8 encoding
$conn->set_charset("utf8mb4");
?>