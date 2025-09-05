<?php
session_start();
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);

    
    // Update other profile details
    $query = "UPDATE Users 
              SET full_name = '$full_name', email = '$email', address = '$address', phone_number = '$phone_number' 
              WHERE ID = $user_id";
    if (mysqli_query($conn, $query)) {
        header("Location: edit_profile.php?success=Profile updated successfully");
    } else {
        header("Location: edit_profile.php?error=Failed to update profile");
    }
}
?>
