<?php
require 'db_connection.php';
$result = mysqli_query($conn, "SELECT Teachers.ID, Users.full_name 
    FROM Teachers 
    INNER JOIN Users ON Teachers.user_id = Users.ID");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Class</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Add New Class</h2>
        <form action="add_class_action.php" method="POST" class="mt-4">
            <div class="mb-3">
                <label for="class_name" class="form-label">Class Name</label>
                <input type="text" name="class_name" id="class_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="teacher_id" class="form-label">Assign Teacher</label>
                <select name="teacher_id" id="teacher_id" class="form-select" required>
                    <?php while ($teacher = mysqli_fetch_assoc($result)) { ?>
                        <option value="<?php echo $teacher['ID']; ?>"><?php echo htmlspecialchars($teacher['full_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Class</button>
        </form>
    </div>
</body>
</html>
