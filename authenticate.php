<?php
session_name('LAB9EXP1');
session_start();

$email_login = $_POST['email'];
$password_login = $_POST['password'];

$conn = new mysqli('localhost', 'root', '', 'login_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    $stmt = $conn->prepare("SELECT firstName, password FROM login_table WHERE email = ?");
    $stmt->bind_param("s", $email_login);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($firstName, $hashed_password);
        $stmt->fetch();

        if (password_verify($password_login, $hashed_password)) {
            $_SESSION['user_email'] = $email_login;
            $_SESSION['user_firstName'] = $firstName;
            header("Location: dashboard.php");
            exit();
        }
    }

    $stmt->close();
    $conn->close();
    header("Location: login.html?error=invalid");
    exit();
}
?>
