<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = intval($_POST['user_id']);

    // Insert into Parents table
    $query = "INSERT INTO Parents (user_id) VALUES ($user_id)";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_parents.php?success=Parent added successfully");
    } else {
        header("Location: add_parent.php?error=Failed to add parent");
    }
}
?>
