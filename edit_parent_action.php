<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $parent_id = intval($_POST['id']);

    // For now, there are no editable fields for parents in this structure.
    // The ID is just passed through to maintain consistency.

    header("Location: manage_parents.php?success=Parent updated successfully");
} else {
    header("Location: manage_parents.php?error=Invalid request");
}
?>
