<?php
// --- DATABASE CONFIGURATION ---
$host = "127.0.0.1";
$username = "root"; // Default XAMPP/WAMP username
$password = "";     // Default password is empty
$dbname = "quiz_db";
$port = 3307;       // Your specific MySQL port

// Create Connection
$conn = new mysqli($host, $username, $password, $dbname, $port);

// Check if the connection worked
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
