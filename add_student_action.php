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
    $grade = mysqli_real_escape_string($conn, $_POST['grade']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);

    // Insert into Students table
    $query = "INSERT INTO Students (user_id, grade, section) VALUES ($user_id, '$grade', '$section')";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_students.php?success=Student added successfully");
    } else {
        header("Location: add_student.php?error=Failed to add student");
    }
}
?>
