<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "book_d";

// Database Connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Admin ka Username & Password
$admin_user = "admin";
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT); // Password Hashing

// SQL Query
$sql = "INSERT INTO admin (username, password) VALUES ('$admin_user', '$admin_pass')";

if ($conn->query($sql) === TRUE) {
    echo "Admin successfully added!";
} else {
    echo "Error: " . $conn->error;
}

// Close Connection
$conn->close();
?>
