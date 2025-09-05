<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = intval($_POST['id']);
    $grade = mysqli_real_escape_string($conn, $_POST['grade']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);

    // Update the student's grade and section
    $query = "UPDATE Students SET grade = '$grade', section = '$section' WHERE ID = $student_id";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_students.php?success=Student updated successfully");
    } else {
        header("Location: edit_student.php?id=$student_id&error=Failed to update student");
    }
} else {
    header("Location: manage_students.php?error=Invalid request");
}
?>
