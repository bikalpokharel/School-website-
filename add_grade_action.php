<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = intval($_POST['student_id']);
    $assignment_id = intval($_POST['assignment_id']);
    $grade = mysqli_real_escape_string($conn, $_POST['grade']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    // Insert the grade
    $query = "INSERT INTO Grades (assignment_id, student_id, grade, feedback) 
              VALUES ($assignment_id, $student_id, '$grade', '$feedback')";
    if (mysqli_query($conn, $query)) {
        // Fetch the user ID for the student
        $student_query = "SELECT user_id FROM Students WHERE ID = $student_id";
        $student_result = mysqli_query($conn, $student_query);
        $student = mysqli_fetch_assoc($student_result);
        $user_id = $student['user_id'];

        // Insert a notification for the student
        $message = "New grade added for assignment ID: $assignment_id";
        $notification_query = "INSERT INTO Notifications (user_id, message, type) 
                               VALUES ($user_id, '$message', 'Grade')";
        mysqli_query($conn, $notification_query);

        header("Location: manage_grades.php?success=Grade added successfully");
    } else {
        header("Location: add_grade.php?error=Failed to add grade");
    }
}
?>
