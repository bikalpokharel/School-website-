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
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);

    // Insert into Teachers table
    $query = "INSERT INTO Teachers (user_id, specialization) VALUES ($user_id, '$specialization')";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_teachers.php?success=Teacher added successfully");
    } else {
        header("Location: add_teacher.php?error=Failed to add teacher");
    }
}
?>
