<?php
session_start();
require 'db_connection.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $query = "UPDATE Notifications SET read_status = 1 WHERE user_id = $user_id AND read_status = 0";
    mysqli_query($conn, $query);
}
?>
