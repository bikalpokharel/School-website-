<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

// Validate the student ID
if (!isset($_GET['id'])) {
    header("Location: manage_students.php?error=Student ID is missing");
    exit;
}

$student_id = intval($_GET['id']);
$query = "SELECT Students.ID, Students.grade, Students.section, Users.full_name, Users.email 
          FROM Students 
          INNER JOIN Users ON Students.user_id = Users.ID 
          WHERE Students.ID = $student_id";
$result = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    header("Location: manage_students.php?error=Student not found");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Edit Student</h2>
        <form action="edit_student_action.php" method="POST" class="mt-4">
            <!-- Hidden field to store student ID -->
            <input type="hidden" name="id" value="<?php echo $student['ID']; ?>">

            <div class="mb-3">
                <label for="full_name" class="form-label">Full Name</label>
                <input type="text" name="full_name" id="full_name" class="form-control" value="<?php echo htmlspecialchars($student['full_name']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($student['email']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="grade" class="form-label">Grade</label>
                <input type="text" name="grade" id="grade" class="form-control" value="<?php echo htmlspecialchars($student['grade']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="section" class="form-label">Section</label>
                <input type="text" name="section" id="section" class="form-control" value="<?php echo htmlspecialchars($student['section']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Student</button>
        </form>
        <div class="text-center mt-4">
            <a href="manage_students.php" class="btn btn-secondary">Back to Students</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
