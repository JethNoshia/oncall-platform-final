<?php
$host = "localhost";   // XAMPP default
$user = "root";        // default username
$pass = "";            // default password (walang laman sa XAMPP)
$db   = "oncall_db";   // pangalan ng database mo


$conn = new mysqli($host, $user, $pass, $db);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
