<?php
$servername = "localhost"; // Change if your server is different
$username = "root"; // Update to your MySQL username
$password = ""; // Update to your MySQL password
$dbname = "school_management"; // Ensure the database exists

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
