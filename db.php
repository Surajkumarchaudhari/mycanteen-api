<?php
$host = 'localhost';
$username = 'root'; // Change this to your MySQL username
$password = ''; // Change this to your MySQL password
$database = 'mycanteen';

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die(json_encode([
        "status" => "error",
        "message" => "Connection failed: " . mysqli_connect_error()
    ]));
}

// Set charset
mysqli_set_charset($conn, "utf8");
?>