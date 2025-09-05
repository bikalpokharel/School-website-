<?php
session_start();
require 'db_connection.php';

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: login.php?error=Unauthorized access");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Middle Point School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

<!-- Include Navbar -->
<?php include 'nav.php'; ?>

<!-- Hero Section -->
<section class="hero-section py-5" style="background: linear-gradient(to right, #6a11cb, #2575fc); color: white;">
    <div class="container text-center">
        <h1 class="fw-bold">Admin Dashboard</h1>
        <p class="lead">Manage students, teachers, events, and more.</p>
    </div>
</section>

<!-- Dashboard Sections -->
<div class="container my-5">
    <div class="row g-4">
        <!-- Manage Users -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-center">
                <i class="fas fa-users fa-3x text-primary"></i>
                <h4 class="fw-bold mt-3">Manage Users</h4>
                <p>View, edit, or remove users from the system.</p>
                <a href="manage_users.php" class="btn btn-primary">Go</a>
            </div>
        </div>

        <!-- Manage Parents -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-center">
                <i class="fas fa-user-friends fa-3x text-success"></i>
                <h4 class="fw-bold mt-3">Manage Parents</h4>
                <p>Update and manage parent information.</p>
                <a href="manage_parents.php" class="btn btn-success">Go</a>
            </div>
        </div>

        <!-- Manage Students -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-center">
                <i class="fas fa-user-graduate fa-3x text-info"></i>
                <h4 class="fw-bold mt-3">Manage Students</h4>
                <p>Handle student records and academic details.</p>
                <a href="manage_students.php" class="btn btn-info">Go</a>
            </div>
        </div>

        <!-- Manage Teachers -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-center">
                <i class="fas fa-chalkboard-teacher fa-3x text-warning"></i>
                <h4 class="fw-bold mt-3">Manage Teachers</h4>
                <p>Assign teachers and update details.</p>
                <a href="manage_teachers.php" class="btn btn-warning">Go</a>
            </div>
        </div>

        <!-- Manage Grades -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-center">
                <i class="fas fa-clipboard-list fa-3x text-danger"></i>
                <h4 class="fw-bold mt-3">Manage Grades</h4>
                <p>Update and track student grades.</p>
                <a href="manage_grades.php" class="btn btn-danger">Go</a>
            </div>
        </div>

        <!-- Manage Classes -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-center">
                <i class="fas fa-school fa-3x text-dark"></i>
                <h4 class="fw-bold mt-3">Manage Classes</h4>
                <p>Organize class schedules and teachers.</p>
                <a href="manage_classes.php" class="btn btn-dark">Go</a>
            </div>
        </div>

        <!-- Manage Assignments -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-center">
                <i class="fas fa-book-open fa-3x text-secondary"></i>
                <h4 class="fw-bold mt-3">Manage Assignments</h4>
                <p>Assign and review student assignments.</p>
                <a href="manage_assignments.php" class="btn btn-secondary">Go</a>
            </div>
        </div>

        <!-- Manage Events -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-center">
                <i class="fas fa-calendar-alt fa-3x text-primary"></i>
                <h4 class="fw-bold mt-3">Manage Events</h4>
                <p>Plan and organize school events.</p>
                <a href="manage_events.php" class="btn btn-primary">Go</a>
            </div>
        </div>

        <!-- Manage Notifications -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-center">
                <i class="fas fa-bell fa-3x text-danger"></i>
                <h4 class="fw-bold mt-3">Manage Notifications</h4>
                <p>Send important updates to users.</p>
                <a href="notifications.php" class="btn btn-danger">Go</a>
            </div>
        </div>
    </div>
</div>

<!-- Logout Button -->
<div class="container text-center my-4">
    <a href="logout.php" class="btn btn-outline-danger btn-lg">Logout</a>
</div>

<!-- Include Footer -->
<?php include 'footer.php'; ?>

</body>
</html>
