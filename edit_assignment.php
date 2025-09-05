<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: manage_assignments.php?error=Assignment ID is missing");
    exit;
}

$id = intval($_GET['id']);
$query = "SELECT * FROM Assignments WHERE ID = $id";
$result = mysqli_query($conn, $query);
$assignment = mysqli_fetch_assoc($result);

if (!$assignment) {
    header("Location: manage_assignments.php?error=Assignment not found");
    exit;
}

// Fetch all classes for the dropdown
$class_query = "SELECT * FROM Classes";
$class_result = mysqli_query($conn, $class_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Assignment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Edit Assignment</h2>
        <form action="edit_assignment_action.php" method="POST" class="mt-4">
            <input type="hidden" name="id" value="<?php echo $assignment['ID']; ?>">
            <div class="mb-3">
                <label for="title" class="form-label">Assignment Title</label>
                <input type="text" name="title" id="title" class="form-control" value="<?php echo htmlspecialchars($assignment['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" required><?php echo htmlspecialchars($assignment['description']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="due_date" class="form-label">Due Date</label>
                <input type="date" name="due_date" id="due_date" class="form-control" value="<?php echo $assignment['due_date']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="class_id" class="form-label">Class</label>
                <select name="class_id" id="class_id" class="form-select" required>
                    <?php while ($class = mysqli_fetch_assoc($class_result)) { ?>
                        <option value="<?php echo $class['ID']; ?>" <?php echo $class['ID'] == $assignment['class_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($class['class_name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Assignment</button>
        </form>
        <div class="text-center mt-4">
            <a href="manage_assignments.php" class="btn btn-secondary">Back to Assignments</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
