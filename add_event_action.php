<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $event_date = mysqli_real_escape_string($conn, $_POST['event_date']);

    // Insert the event
    $query = "INSERT INTO Events (title, description, event_date) 
              VALUES ('$title', '$description', '$event_date')";

    if (mysqli_query($conn, $query)) {
        // Fetch all users to send notifications
        $users_query = "SELECT ID FROM Users";
        $users_result = mysqli_query($conn, $users_query);

        while ($user = mysqli_fetch_assoc($users_result)) {
            $user_id = $user['ID'];
            $message = "New event: $title";

            $notification_query = "INSERT INTO Notifications (user_id, message, type) 
                                   VALUES ($user_id, '$message', 'Event')";

            mysqli_query($conn, $notification_query);
        }

        // Store success message in a session
        $_SESSION['success_message'] = "Event added successfully!";

        // Redirect to Admin Dashboard
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Failed to add event.";
        header("Location: add_event.php");
        exit();
    }
}
?>
