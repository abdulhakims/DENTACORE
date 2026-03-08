<?php
// Database connection settings
$servername = "localhost";   // usually 'localhost'
$username   = "root";        // your MySQL username (default: root)
$password   = "";            // your MySQL password (if any)
$database   = "dentacore"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: you can uncomment this for debugging
// echo "Connected successfully";
?>