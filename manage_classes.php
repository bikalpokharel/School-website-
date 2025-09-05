<?php
session_start();
require 'db_connection.php';

if ($_SESSION['role'] !== 'Administrator') {
    header("Location: index.php");
    exit;
}

$result = mysqli_query($conn, "SELECT Classes.ID, Classes.class_name, Teachers.specialization, Users.full_name AS teacher_name 
    FROM Classes 
    INNER JOIN Teachers ON Classes.teacher_id = Teachers.ID 
    INNER JOIN Users ON Teachers.user_id = Users.ID");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Classes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Manage Classes</h2>
        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Class Name</th>
                    <th>Teacher</th>
                    <th>Specialization</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($class = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $class['ID']; ?></td>
                        <td><?php echo htmlspecialchars($class['class_name']); ?></td>
                        <td><?php echo htmlspecialchars($class['teacher_name']); ?></td>
                        <td><?php echo htmlspecialchars($class['specialization']); ?></td>
                        <td>
                            <a href="edit_class.php?id=<?php echo $class['ID']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_class.php?id=<?php echo $class['ID']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <div class="text-center mt-4">
            <a href="add_class.php" class="btn btn-success">Add New Class</a>
            <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
