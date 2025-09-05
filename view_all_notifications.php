<?php
session_start();
require 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = "SELECT message, type, sent_at, read_status 
          FROM Notifications 
          WHERE user_id = $user_id 
          ORDER BY sent_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">All Notifications</h2>
        <ul class="list-group mt-4">
            <?php while ($notification = mysqli_fetch_assoc($result)): ?>
                <li class="list-group-item">
                    <p class="mb-1"><?php echo htmlspecialchars($notification['message']); ?></p>
                    <small class="text-muted">Sent at: <?php echo htmlspecialchars($notification['sent_at']); ?></small>
                    <?php if ($notification['read_status'] == 0): ?>
                        <span class="badge bg-danger">New</span>
                    <?php endif; ?>
                </li>
            <?php endwhile; ?>
        </ul>
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
