<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

// Fetch all assignments
$query = "SELECT Assignments.ID, Assignments.title, Assignments.description, Assignments.due_date, Classes.class_name 
          FROM Assignments 
          INNER JOIN Classes ON Assignments.class_id = Classes.ID 
          ORDER BY due_date ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Assignments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Manage Assignments</h2>
        <div class="text-end mb-3">
            <a href="add_assignment.php" class="btn btn-success">Add New Assignment</a>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Due Date</th>
                    <th>Class</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($assignment = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $assignment['ID']; ?></td>
                        <td><?php echo htmlspecialchars($assignment['title']); ?></td>
                        <td><?php echo htmlspecialchars($assignment['description']); ?></td>
                        <td><?php echo htmlspecialchars($assignment['due_date']); ?></td>
                        <td><?php echo htmlspecialchars($assignment['class_name']); ?></td>
                        <td>
                            <a href="edit_assignment.php?id=<?php echo $assignment['ID']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_assignment.php?id=<?php echo $assignment['ID']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this assignment?')">Delete</a>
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
