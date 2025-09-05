<?php
require 'db_connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM Events WHERE ID = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_events.php?message=Event deleted successfully");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
