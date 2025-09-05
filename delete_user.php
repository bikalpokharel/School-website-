<?php
require 'db_connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM Users WHERE ID = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_users.php?message=User deleted successfully");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
