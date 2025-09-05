<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

// Fetch all parents with their user details
$query = "SELECT Parents.ID, Users.full_name, Users.email 
          FROM Parents 
          INNER JOIN Users ON Parents.user_id = Users.ID";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Parents</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Manage Parents</h2>
        <div class="text-end mb-3">
            <a href="add_parent.php" class="btn btn-success">Add New Parent</a>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($parent = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $parent['ID']; ?></td>
                        <td><?php echo htmlspecialchars($parent['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($parent['email']); ?></td>
                        <td>
                            <a href="edit_parent.php?id=<?php echo $parent['ID']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_parent.php?id=<?php echo $parent['ID']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this parent?')">Delete</a>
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
