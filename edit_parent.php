<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}

// Validate the parent ID
if (!isset($_GET['id'])) {
    header("Location: manage_parents.php?error=Parent ID is missing");
    exit;
}

$parent_id = intval($_GET['id']);
$query = "SELECT Parents.ID, Users.full_name, Users.email 
          FROM Parents 
          INNER JOIN Users ON Parents.user_id = Users.ID 
          WHERE Parents.ID = $parent_id";
$result = mysqli_query($conn, $query);
$parent = mysqli_fetch_assoc($result);

if (!$parent) {
    header("Location: manage_parents.php?error=Parent not found");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Parent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Edit Parent</h2>
        <form action="edit_parent_action.php" method="POST" class="mt-4">
            <!-- Hidden field to store parent ID -->
            <input type="hidden" name="id" value="<?php echo $parent['ID']; ?>">

            <div class="mb-3">
                <label for="full_name" class="form-label">Full Name</label>
                <input type="text" name="full_name" id="full_name" class="form-control" value="<?php echo htmlspecialchars($parent['full_name']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($parent['email']); ?>" readonly>
            </div>
            <button type="submit" class="btn btn-primary w-100">Save Changes</button>
        </form>
        <div class="text-center mt-4">
            <a href="manage_parents.php" class="btn btn-secondary">Back to Parents</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3
