<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $teacher_id = intval($_POST['id']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);

    // Update the teacher's specialization
    $query = "UPDATE Teachers SET specialization = '$specialization' WHERE ID = $teacher_id";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_teachers.php?success=Teacher updated successfully");
    } else {
        header("Location: edit_teacher.php?id=$teacher_id&error=Failed to update teacher");
    }
} else {
    header("Location: manage_teachers.php?error=Invalid request");
}
?>
