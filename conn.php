<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "hentai_fun_1";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
