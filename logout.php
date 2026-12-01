<?php
session_name('LAB9EXP1');
session_start();
setcookie(session_name(), '', time() - 1, '/');
session_destroy();
header("Location: login.html?error=logged_out");
exit();
?>
