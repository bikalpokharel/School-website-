<?php
  // about.php
  session_start();
  $pageTitle = "About Us - Middle Point School";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to external stylesheet -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        .hero-section {
            position: relative;
            width: 100%;
            height: 80vh;
            background: url('school-img1.png') no-repeat center center/cover;
        }
        .overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); /* Dark overlay for readability */
        }
        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
        }
        .card {
            transition: transform 0.3s ease-in-out;
            border-radius: 10px;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .icon {
            font-size: 50px;
            color: #007bff;
        }
    </style>
</head>
<body>
    
    <?php include 'nav.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1 class="display-4 fw-bold">About Middle Point School</h1>
            <p class="lead">Shaping the Future, One Student at a Time</p>
            <a href="index.php" class="btn btn-primary btn-lg mt-3">Home</a>
        </div>
    </section>
    
    <main class="container my-5">
        <section class="about-section text-center">
            <h2 class="fw-bold text-primary">Who We Are</h2>
            <p class="lead">Middle Point School is a center of academic excellence, fostering curiosity, creativity, and leadership. We equip students with the knowledge and skills to excel in a rapidly evolving world.</p>
        </section>
        
        <section class="row text-center my-5">
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm">
                    <i class="fas fa-lightbulb icon"></i>
                    <h3 class="fw-bold text-secondary">Our Mission</h3>
                    <p>To nurture innovation and critical thinking, empowering students to lead with confidence and integrity.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm">
                    <i class="fas fa-globe icon"></i>
                    <h3 class="fw-bold text-secondary">Our Vision</h3>
                    <p>To be a globally recognized institution that inspires lifelong learning and impactful contributions to society.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm">
                    <i class="fas fa-chart-line icon"></i>
                    <h3 class="fw-bold text-secondary">Our Goal</h3>
                    <p>To provide a world-class education that combines academic excellence with character development.</p>
                </div>
            </div>
        </section>
        
        <section class="our-values text-center my-5">
            <h3 class="fw-bold text-primary">Core Values That Define Us</h3>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h4>Excellence</h4>
                        <p>We pursue the highest academic standards with a commitment to continuous improvement.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h4>Integrity</h4>
                        <p>We foster a culture of honesty, respect, and responsibility among our students and staff.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h4>Innovation</h4>
                        <p>We encourage students to explore new ideas and embrace creativity in problem-solving.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card p-4 shadow-sm">
                        <h4>Community</h4>
                        <p>We believe in the power of collaboration and building strong, supportive relationships.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>