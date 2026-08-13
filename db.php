<?php
$servername = "localhost";
$username   = "root";     // Adjust to your MySQL username
$password   = "";         // Adjust to your MySQL password
$dbname     = "boxing_db";

// Establish MySQLi Connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>