<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

// Fetch all grades with student and assignment details
$query = "SELECT Grades.ID, Assignments.title AS assignment, Students.ID AS student_id, Users.full_name AS student_name, Grades.grade, Grades.feedback 
          FROM Grades
          INNER JOIN Assignments ON Grades.assignment_id = Assignments.ID
          INNER JOIN Students ON Grades.student_id = Students.ID
          INNER JOIN Users ON Students.user_id = Users.ID";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Grades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Manage Grades</h2>
        <div class="text-end mb-3">
            <a href="add_grade.php" class="btn btn-success">Add New Grade</a>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Assignment</th>
                    <th>Student</th>
                    <th>Grade</th>
                    <th>Feedback</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($grade = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $grade['ID']; ?></td>
                        <td><?php echo htmlspecialchars($grade['assignment']); ?></td>
                        <td><?php echo htmlspecialchars($grade['student_name']); ?> (ID: <?php echo $grade['student_id']; ?>)</td>
                        <td><?php echo htmlspecialchars($grade['grade']); ?></td>
                        <td><?php echo htmlspecialchars($grade['feedback']); ?></td>
                        <td>
                            <a href="edit_grade.php?id=<?php echo $grade['ID']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_grade.php?id=<?php echo $grade['ID']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this grade?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <div class="text-center mt-4">
            <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
