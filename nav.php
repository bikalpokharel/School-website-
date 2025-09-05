<?php
session_start();
require 'db_connection.php';

// Redirect to login if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get user details from the database
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM Users WHERE ID = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// If the user is not found, redirect to login
if (!$user) {
    header("Location: login.php?error=User not found");
    exit;
}
?>
 <!-- Bootstrap -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
 
    <!-- Header Section -->
    <header class="bg-primary text-white py-3">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
        <!-- Logo and Title -->
        <div class="d-flex align-items-center mb-3 mb-md-0">
            <img src="./logo.png" alt="Logo" class="me-3" style="width: 50px; height: 50px;">
            <h1 class="h4 fw-bold mb-0">MIDDLE POINT SCHOOL</h1>
        </div>

        <!-- Contact Info -->
        <div class="d-none d-md-flex align-items-center">
            <div class="text-white me-4">
                <i class="fas fa-envelope me-2"></i>
                <span>middlepointschool2056@gmail.com</span>
            </div>
            <div class="text-white me-4">
                <i class="fas fa-phone me-2"></i>
                <span>01-5121002 | 01-5121003</span>
            </div>
            <!-- Social Icons -->
            <div class="d-flex">
                <a href="#" class="btn btn-light btn-sm rounded-circle me-2">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="btn btn-light btn-sm rounded-circle me-2">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="btn btn-light btn-sm rounded-circle">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
        </div>

          <!-- Notifications and Profile Dropdown -->
          <div class="d-flex align-items-center">
            <!-- Notifications Dropdown -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php
                // Fetch the latest notifications for the logged-in user
                $user_id = $_SESSION['user_id'];
                $notifications_query = "SELECT message, sent_at FROM Notifications WHERE user_id = $user_id ORDER BY sent_at DESC LIMIT 5";
                $notifications_result = mysqli_query($conn, $notifications_query);
                $has_notifications = mysqli_num_rows($notifications_result) > 0;
                ?>
                <div class="dropdown me-3">
                    <button class="btn btn-light position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <?php if ($has_notifications): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                New
                            </span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown" style="min-width: 300px;">
                        <li class="dropdown-header">Notifications</li>
                        <?php if ($has_notifications): ?>
                            <?php while ($notification = mysqli_fetch_assoc($notifications_result)): ?>
                                <li class="dropdown-item">
                                    <p class="mb-1"><?php echo htmlspecialchars($notification['message']); ?></p>
                                    <small class="text-muted">Sent at: <?php echo htmlspecialchars($notification['sent_at']); ?></small>
                                </li>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <li class="dropdown-item text-muted">No new notifications</li>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>


            <!-- Profile Dropdown or Login Button -->
            <style>
               .dropdown-menu {
                    z-index: 1051 !important; /* Ensures it appears above navbar */
                    position: absolute !important; /* Prevent Bootstrap issues */
                }
            </style>

            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="dropdown">
                    <button class="btn btn-light fw-bold dropdown-toggle px-4" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li><a class="dropdown-item" href="profile.php">View Profile</a></li>
                        <li><a class="dropdown-item" href="edit_profile.php">Edit Profile</a></li>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Administrator'): ?>
                            <li><a class="dropdown-item text-danger fw-bold" href="admin_dashboard.php">Admin Dashboard</a></li>
                        <?php endif; ?>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-light fw-bold px-4">Login</a>
            <?php endif; ?>
`
    </div>
</header>


     <!-- Navigation Bar -->
     <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav w-100 text-uppercase fw-bold">
                <li class="nav-item flex-fill text-center">
                    <a class="nav-link text-dark " href="index.php">Home</a>
                </li>
                <li class="nav-item flex-fill text-center">
                    <a class="nav-link text-dark" href="about.php">About Us</a>
                </li>
                <li class="nav-item flex-fill text-center">
                    <a class="nav-link text-dark" href="academics.php">Academics</a>
                </li>
                <li class="nav-item flex-fill text-center">
                    <a class="nav-link text-dark" href="admissions.php">Admissions</a>
                </li>
                <li class="nav-item flex-fill text-center">
                    <a class="nav-link text-dark" href="events.php">Events</a>
                </li>
                <li class="nav-item flex-fill text-center">
                    <a class="nav-link text-dark" href="contact.php">Contact Us</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
