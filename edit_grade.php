<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: manage_grades.php?error=Grade ID is missing");
    exit;
}

$grade_id = intval($_GET['id']);
$query = "SELECT * FROM Grades WHERE ID = $grade_id";
$result = mysqli_query($conn, $query);
$grade = mysqli_fetch_assoc($result);

if (!$grade) {
    header("Location: manage_grades.php?error=Grade not found");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Grade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Edit Grade</h2>
        <form action="edit_grade_action.php" method="POST" class="mt-4">
            <input type="hidden" name="id" value="<?php echo $grade['ID']; ?>">
            <div class="mb-3">
                <label for="grade" class="form-label">Grade</label>
                <input type="text" name="grade" id="grade" class="form-control" value="<?php echo htmlspecialchars($grade['grade']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="feedback" class="form-label">Feedback</label>
                <textarea name="feedback" id="feedback" class="form-control"><?php echo htmlspecialchars($grade['feedback']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Grade</button>
        </form>
        <div class="text-center mt-4">
            <a href="manage_gr
