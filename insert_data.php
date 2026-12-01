<?php
session_name('LAB9EXP1');
session_start();

$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$password = $_POST['password'];
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$phoneCode = $_POST['phoneCode'];
$phone_number = $_POST['phone_number'];

$conn = new mysqli('localhost', 'root', '', 'login_db');

if ($conn === false) {
    die("Connection failed: " . $conn->connect_error);
} else {
    $stmt = $conn->prepare("insert into login_table
        (firstName, lastName, gender, email, password, phoneCode, phone_number)
        values(?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssii",
        $firstName, $lastName, $gender, $email, $hashed_password, $phoneCode, $phone_number);
    $execval = $stmt->execute();
}

if ($execval) {
    $stmt->close();
    $conn->close();
    header("Location: login.html");
    exit();
} else {
    die("Error during insertion: " . $stmt->error);
}
?>