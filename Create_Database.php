<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn === false) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected Successfully <br>";
}

// Create database
$sql = "CREATE DATABASE login_db";
if ($conn->query($sql) === TRUE) {
    echo "Database Created Successfully <br>";
} else {
    echo "Error Creating Database: " . $conn->error;
}

$conn->close();
?>
