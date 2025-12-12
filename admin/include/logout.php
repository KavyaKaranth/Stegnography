<?php
session_start();

unset($_SESSION['isLogin']);
unset($_SESSION['email']);
unset($_SESSION['type']);
unset($_SESSION['isAdmin']);

// Alert user using JavaScript
echo "<script>alert('You have logged out successfully');</script>";

// Redirect using PHP headers
header('Location: /Steganography/login.php');
exit();
?>