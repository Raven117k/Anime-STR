<?php
$host = 'localhost';
$db   = 'hentai_fun_1'; // Replace with your actual DB name
$user = 'root';               // Default in XAMPP
$pass = '';                   // Default is empty

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
