<?php
  // admissions.php
  session_start();
  require 'db_connection.php';
  $pageTitle = "Admissions - Middle Point School";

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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
    
    <?php include 'nav.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section" style="background: url('school-img1.png') no-repeat center center/cover; height: 80vh; position: relative;">
        <div class="overlay" style="position: absolute; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5);"></div>
        <div class="hero-content text-center text-white" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
            <h1 class="display-4 fw-bold">Admissions</h1>
            <p class="lead">Your journey to excellence starts here!</p>
            <a href="index.php" class="btn btn-primary btn-lg mt-3">Home</a>
        </div>
    </section>
    
    <main class="container-fluid my-5 px-5">
        <section class="admissions text-left w-100">
            <h1 class="fw-light">MPEBS <span class="fw-bold">Admissions.</span></h1>
            <p class="lead">Middle Point School welcomes students from diverse backgrounds, ensuring equal opportunities in education. We are committed to providing an inclusive learning environment for all.</p>
            <p class="lead">Our admission process is designed to identify students who will thrive in our dynamic academic setting. We value curiosity, creativity, and a passion for learning.</p>
            
            <h3 class="fw-light mt-5"><span>Admission <strong class="fw-bold">Requirements.</strong></span></h3>
            <ul class="list-group list-group-flush mt-4 w-100">
                <li class="list-group-item d-flex align-items-center shadow-sm"><i class="fas fa-check-circle text-success me-2"></i> Report card/Mark sheet of the current class.</li>
                <li class="list-group-item d-flex align-items-center shadow-sm"><i class="fas fa-check-circle text-success me-2"></i> Transfer certificate (TC)/Character Certificate.</li>
                <li class="list-group-item d-flex align-items-center shadow-sm"><i class="fas fa-check-circle text-success me-2"></i> Birth certificate issued by the Ward.</li>
                <li class="list-group-item d-flex align-items-center shadow-sm"><i class="fas fa-check-circle text-success me-2"></i> Two copies of recent passport-size photos.</li>
            </ul>
            <div class="d-flex justify-content-start mt-4">
                <a href="contact.php" class="btn btn-secondary btn-lg">Enquire Now</a>
            </div>
        </section>
        
        <section class="admissions-benefits my-5">
            <h3 class="fw-bold text-primary">Why Choose Middle Point School?</h3>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm text-center">
                        <i class="fas fa-book-reader icon text-warning" style="font-size: 50px;"></i>
                        <h4>Innovative Curriculum</h4>
                        <p>Our curriculum is designed to nurture creativity and critical thinking, preparing students for future challenges.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm text-center">
                        <i class="fas fa-users icon text-info" style="font-size: 50px;"></i>
                        <h4>Experienced Faculty</h4>
                        <p>We have a team of dedicated educators who are passionate about shaping young minds.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm text-center">
                        <i class="fas fa-globe icon text-success" style="font-size: 50px;"></i>
                        <h4>Global Perspective</h4>
                        <p>We encourage students to think globally and engage in diverse cultural experiences.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
