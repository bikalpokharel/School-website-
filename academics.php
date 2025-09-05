<?php
  // academics.php
  session_start();
  require 'db_connection.php';
  $pageTitle = "Academics - Middle Point School";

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
    <section class="hero-section" style="background: url('school-img2.png') no-repeat center center/cover; height: 80vh; position: relative;">
        <div class="overlay" style="position: absolute; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5);"></div>
        <div class="hero-content text-center text-white" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
            <h1 class="display-4 fw-bold">Academics</h1>
            <p class="lead">Empowering students through innovative learning.</p>
            <a href="index.php" class="btn btn-primary btn-lg mt-3">Home</a>
        </div>
    </section>
    
    <main class="container-fluid my-5 px-5">
        <section class="academics text-left w-100">
            <h1 class="fw-light">MPEBS <span class="fw-bold">Academics.</span></h1>
            <p class="lead">At Middle Point School, we strive for academic excellence by offering a comprehensive and dynamic curriculum tailored to different learning styles. Our academic programs are designed to nurture critical thinking, creativity, and lifelong learning.</p>
        </section>
        
        <section class="row text-center my-5">
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm">
                    <i class="fas fa-book icon text-primary" style="font-size: 50px;"></i>
                    <h4>Primary Education</h4>
                    <p>Building a strong foundation in literacy, numeracy, and social skills through interactive learning.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm">
                    <i class="fas fa-user-graduate icon text-success" style="font-size: 50px;"></i>
                    <h4>Secondary Education</h4>
                    <p>Fostering intellectual curiosity and preparing students for higher education with a balanced curriculum.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm">
                    <i class="fas fa-microscope icon text-warning" style="font-size: 50px;"></i>
                    <h4>STEM Programs</h4>
                    <p>Encouraging hands-on learning in science, technology, engineering, and mathematics for real-world applications.</p>
                </div>
            </div>
        </section>
        
        <section class="extra-curricular text-center my-5">
            <h3 class="fw-bold text-primary">Beyond the Classroom</h3>
            <p class="lead">We believe that education goes beyond textbooks. Our extracurricular programs enrich students' personal growth and leadership skills.</p>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h4>Sports & Athletics</h4>
                        <p>Engaging students in physical activities to promote teamwork and a healthy lifestyle.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h4>Arts & Music</h4>
                        <p>Providing platforms for students to express themselves creatively through various art forms.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h4>Leadership Programs</h4>
                        <p>Empowering students with leadership skills through student councils, debates, and workshops.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
