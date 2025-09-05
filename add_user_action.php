<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $query = "INSERT INTO Users (username, full_name, email, role, password, created_at) 
              VALUES ('$username', '$full_name', '$email', '$role', '$password', NOW())";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_users.php?message=User added successfully");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}
?>
