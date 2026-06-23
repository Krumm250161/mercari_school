<?php
// Database connection settings
$host = "localhost";
$username = "root";
$password = ""; // Laragon default is empty
$database = "mercari_db";

// Connect to MySQL
$conn = new mysqli($host, $username, $password, $database);

// Check if the connection failed
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>