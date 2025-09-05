<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

// Fetch all students and assignments for dropdowns
$students_query = "SELECT Students.ID, Users.full_name FROM Students INNER JOIN Users ON Students.user_id = Users.ID";
$assignments_query = "SELECT * FROM Assignments";
$students_result = mysqli_query($conn, $students_query);
$assignments_result = mysqli_query($conn, $assignments_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Grade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Add New Grade</h2>
        <form action="add_grade_action.php" method="POST" class="mt-4">
            <div class="mb-3">
                <label for="student_id" class="form-label">Student</label>
                <select name="student_id" id="student_id" class="form-select" required>
                    <?php while ($student = mysqli_fetch_assoc($students_result)) { ?>
                        <option value="<?php echo $student['ID']; ?>"><?php echo htmlspecialchars($student['full_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="assignment_id" class="form-label">Assignment</label>
                <select name="assignment_id" id="assignment_id" class="form-select" required>
                    <?php while ($assignment = mysqli_fetch_assoc($assignments_result)) { ?>
                        <option value="<?php echo $assignment['ID']; ?>"><?php echo htmlspecialchars($assignment['title']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="grade" class="form-label">Grade</label>
                <input type="text" name="grade" id="grade" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="feedback" class="form-label">Feedback</label>
                <textarea name="feedback" id="feedback" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Grade</button>
        </form>
        <div class="text-center mt-4">
            <a href="manage_grades.php" class="btn btn-secondary">Back to Grades</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
