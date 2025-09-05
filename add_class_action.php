<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_name = $_POST['class_name'];
    $teacher_id = intval($_POST['teacher_id']);

    $query = "INSERT INTO Classes (class_name, teacher_id) VALUES ('$class_name', $teacher_id)";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_classes.php?message=Class added successfully");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}
?>
