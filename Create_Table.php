<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn === false) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected Successfully <br>";
}

// Create table
$sql = "CREATE TABLE login_table (
    id INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(20) NOT NULL,
    lastname VARCHAR(20) NOT NULL,
    gender VARCHAR(6) NOT NULL,
    email VARCHAR(30) NOT NULL,
    password VARCHAR(255) NOT NULL,
    phoneCode INT(3) NOT NULL,
    phone_number BIGINT(12) NOT NULL,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP )";

if ($conn->query($sql) === TRUE) {
    echo "Table created successfully <br>";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>