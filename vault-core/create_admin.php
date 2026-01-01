<?php
include 'conn.php';

$username = 'raven_64';
$email = 'luficerplayer31@gmail.com';
$password = 'Rv91827364'; // plain text

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, password) 
        VALUES ('$username', '$email', '$hashedPassword')";

if (mysqli_query($conn, $sql)) {
    echo "Admin created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
