<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];

    $query = "UPDATE Events SET title = '$title', description = '$description', event_date = '$event_date' WHERE ID = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_events.php?message=Event updated successfully");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}
?>
