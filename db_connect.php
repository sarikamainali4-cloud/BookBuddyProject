<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // XAMPP default
$database = "bookbuddydb"; // Your DB name

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
