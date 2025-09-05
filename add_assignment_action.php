<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_id = intval($_POST['class_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $due_date = $_POST['due_date'];

    // Insert the assignment
    $query = "INSERT INTO Assignments (class_id, title, description, due_date) 
              VALUES ($class_id, '$title', '$description', '$due_date')";
    if (mysqli_query($conn, $query)) {
        // Fetch students linked to the class
        $students_query = "SELECT Students.user_id FROM Students 
                           INNER JOIN Classes ON Students.grade = Classes.class_name 
                           WHERE Classes.ID = $class_id";
        $students_result = mysqli_query($conn, $students_query);

        while ($student = mysqli_fetch_assoc($students_result)) {
            $user_id = $student['user_id'];
            $message = "New assignment: $title";
            $notification_query = "INSERT INTO Notifications (user_id, message, type) 
                                   VALUES ($user_id, '$message', 'Assignment')";
            mysqli_query($conn, $notification_query);
        }

        header("Location: manage_assignments.php?success=Assignment added successfully");
    } else {
        header("Location: add_assignment.php?error=Failed to add assignment");
    }
}
?>
