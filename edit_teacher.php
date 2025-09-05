<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

// Validate the teacher ID
if (!isset($_GET['id'])) {
    header("Location: manage_teachers.php?error=Teacher ID is missing");
    exit;
}

$teacher_id = intval($_GET['id']);
$query = "SELECT Teachers.ID, Teachers.specialization, Users.full_name, Users.email 
          FROM Teachers 
          INNER JOIN Users ON Teachers.user_id = Users.ID 
          WHERE Teachers.ID = $teacher_id";
$result = mysqli_query($conn, $query);
$teacher = mysqli_fetch_assoc($result);

if (!$teacher) {
    header("Location: manage_teachers.php?error=Teacher not found");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Edit Teacher</h2>
        <form action="edit_teacher_action.php" method="POST" class="mt-4">
            <!-- Hidden field to store teacher ID -->
            <input type="hidden" name="id" value="<?php echo $teacher['ID']; ?>">

            <div class="mb-3">
                <label for="full_name" class="form-label">Full Name</label>
                <input type="text" name="full_name" id="full_name" class="form-control" value="<?php echo htmlspecialchars($teacher['full_name']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($teacher['email']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="specialization" class="form-label">Specialization</label>
                <input type="text" name="specialization" id="specialization" class="form-control" value="<?php echo htmlspecialchars($teacher['specialization']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Teacher</button>
        </form>
        <div class="text-center mt-4">
            <a href="manage_teachers.php" class="btn btn-secondary">Back to Teachers</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
