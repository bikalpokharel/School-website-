<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

if (isset($_GET['id'])) {
    $notification_id = intval($_GET['id']);
    $query = "DELETE FROM Notifications WHERE ID = $notification_id";
    if (mysqli_query($conn, $query)) {
        header("Location: notifications.php?success=Notification deleted successfully");
    } else {
        header("Location: notifications.php?error=Failed to delete notification");
    }
} else {
    header("Location: notifications.php?error=Invalid request");
}
?>
