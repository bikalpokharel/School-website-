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


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Website</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
   <!-- FAQs Styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

    <!-- Custom Styles -->
    <style>
        .bg-cover {
            background-size: cover;
            background-position: center;
        }

        .btn-circle {
            border-radius: 50%;
            width: 40px;
            height: 40px;
            text-align: center;
            padding: 6px 0;
            font-size: 18px;
            line-height: 1.42857;
        }

        .jumbotron {
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    
<?php include 'nav.php'; ?>

   <!-- Hero Section -->
<section class="jumbotron jumbotron-fluid text-white bg-dark">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <!-- Carousel Items -->
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="d-flex align-items-center justify-content-center" style="height: 80vh; width: 100vw; background-image: url('school-img1.png'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                    <div class="text-center text-white bg-dark bg-opacity-50 p-5 rounded">
                        <h1 class="display-4">Welcome to Our School</h1>
                        <p class="lead">A Place for Learning and Growth</p>
                        <a href="about.php" class="btn btn-warning btn-lg">Learn More</a>
                    </div>
                </div>
            </div>


            <!-- Slide 2 -->
<div class="carousel-item">
    <div class="d-flex align-items-center justify-content-center" style="height: 80vh; width: 100vw; background-image: url('school-img2.png'); background-size: cover; background-position: center;">
        <!-- Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.5);"></div>
        <!-- Content -->
        <div class="text-center text-white position-relative">
            <h1 class="display-4">Excellence in Education</h1>
            <p class="lead">Preparing Students for the Future</p>
            <a href="academics.php" class="btn btn-primary btn-lg">Explore Academics</a>
        </div>
    </div>
</div>

<!-- Slide 3 -->
<div class="carousel-item">
    <div class="d-flex align-items-center justify-content-center" style="height: 80vh; width: 100vw; background-image: url('school-img3.png'); background-size: cover; background-position: center;">
        <!-- Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.5);"></div>
        <!-- Content -->
        <div class="text-center text-white position-relative">
            <h1 class="display-4">Join Our Community</h1>
            <p class="lead">Where Dreams Take Flight</p>
            <a href="admissions.php" class="btn btn-success btn-lg">Join Us</a>
        </div>
    </div>
</div>


        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>


    <!-- Features Section -->
    <div class="container py-5">
        <h3 class="text-center mb-4">Why Choose Us?</h3>
        <div class="row">
            <div class="col-md-4 text-center">
                <i class="fas fa-chalkboard-teacher fa-3x text-primary mb-3"></i>
                <h5>Experienced Teachers</h5>
                <p>Our team of experienced teachers ensures quality education for your child.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-book-open fa-3x text-success mb-3"></i>
                <h5>Comprehensive Curriculum</h5>
                <p>We offer a balanced and comprehensive curriculum for holistic development.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-users fa-3x text-danger mb-3"></i>
                <h5>Community Engagement</h5>
                <p>Engage in various extracurricular activities and community services.</p>
            </div>
        </div>
    </div>
   

           <!-- FAQ Section -->
    <section class="faq-section" style="background: rgba(255, 255, 255, 0.8);">
        <div class="container py-5">
            <div class="faq-header text-center mb-4">
                <h1 class="text-primary">Middle Point School FAQs</h1>
                <div class="faq-tabs d-flex justify-content-center mt-3">
                    <button class="btn btn-outline-primary me-2 active" onclick="showTab('general')">General</button>
                    <button class="btn btn-outline-primary me-2" onclick="showTab('admissions')">Admissions</button>
                    <button class="btn btn-outline-primary me-2" onclick="showTab('academic')">Academic Programs</button>
                    <button class="btn btn-outline-primary" onclick="showTab('events')">Events</button>
                </div>
            </div>
            <div id="faq-content">
                <!-- General FAQs -->
                <div class="faq-category" id="general">
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| What is the mission of Middle Point School?</h5>
                        <p>Our mission is to provide a nurturing environment that fosters academic excellence, creativity, and character development.</p>
                    </div>
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| What are the school hours?</h5>
                        <p>The school operates from 8:00 AM to 3:30 PM, Monday through Friday.</p>
                    </div>
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| Does Middle Point School offer transportation services?</h5>
                        <p>Yes, we provide bus services to various locations. Please contact the school office for route details.</p>
                    </div>
                </div>
                <!-- Admissions FAQs -->
                <div class="faq-category" id="admissions" style="display: none;">
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| How can I apply to Middle Point School?</h5>
                        <p>You can apply online through our website or visit the admissions office for assistance.</p>
                    </div>
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| What are the admission requirements?</h5>
                        <p>Admission requirements include a completed application form, academic transcripts, and a personal interview for certain grades.</p>
                    </div>
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| Is there an application fee?</h5>
                        <p>Yes, there is a non-refundable application fee. Please check our admissions page for the current fee structure.</p>
                    </div>
                </div>
                <!-- Academic Programs FAQs -->
                <div class="faq-category" id="academic" style="display: none;">
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| What academic programs does Middle Point School offer?</h5>
                        <p>We offer a comprehensive curriculum, including STEM, arts, humanities, and physical education.</p>
                    </div>
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| Are there any advanced placement (AP) or honors courses?</h5>
                        <p>Yes, Middle Point School offers a variety of AP and honors courses for high school students.</p>
                    </div>
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| Does the school provide support for students with learning differences?</h5>
                        <p>Yes, we have a dedicated support team to assist students with diverse learning needs.</p>
                    </div>
                </div>
                <!-- Events FAQs -->
                <div class="faq-category" id="events" style="display: none;">
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| What annual events does Middle Point School host?</h5>
                        <p>Key events include the Annual Science Fair, Cultural Day, Sports Week, and Graduation Ceremony.</p>
                    </div>
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| How can I stay updated about school events?</h5>
                        <p>Our school calendar is available on the website, and regular updates are shared via newsletters and the school app.</p>
                    </div>
                    <div class="faq-item border-bottom py-3">
                        <h5 class="fw-bold">| Are parents allowed to participate in school events?</h5>
                        <p>Absolutely! We encourage parent involvement in events such as Parent-Teacher Conferences, cultural programs, and volunteer opportunities.</p>
                    </div>
                </div>
            </div>
            <div class="faq-buttons mt-4 text-center">
                <a href="#" class="btn btn-primary me-2">Ask a Question</a>
                <a href="contact.php" class="btn btn-secondary">Contact Us</a>
            </div>
        </div>
    </section>

    <script>
        function showTab(tabId) {
            const tabs = document.querySelectorAll('.faq-category');
            const buttons = document.querySelectorAll('.faq-tabs button');
            tabs.forEach(tab => tab.style.display = 'none');
            document.getElementById(tabId).style.display = 'block';

            buttons.forEach(button => button.classList.remove('active'));
            event.target.classList.add('active');
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <!-- Contact Form Section -->
    <div class="container py-5">
        <h3 class="text-center mb-4">Contact Us</h3>
        <form>
            <div class="form-row mb-3">
                <div class="col">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" placeholder="Your Name">
                </div>
                <div class="col">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" placeholder="Your Email">
                </div>
            </div>
            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" class="form-control" id="subject" placeholder="Subject">
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea class="form-control" id="message" rows="4" placeholder="Your Message"></textarea>
            </div>
            <button type="submit" class="btn btn-warning btn-block">Send</button>
        </form>
    </div>
    

    <div class="container-fluid py-5 bg-light">
    <div class="row justify-content-center mx-0">
        <!-- Get in Touch Section -->
        <div class="col-lg-12">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <h3 class="text-left text-primary fw-bold mb-4">Get in Touch</h3>
                    <div class="row g-4">
                        <!-- Contact Details -->
                        <div class="col-md-6">
                            <div class="mb-4 d-flex align-items-start">
                                <i class="fas fa-phone-alt text-primary fs-3 me-3"></i>
                                <div>
                                    <h6 class="fw-bold">Phone</h6>
                                    <p class="mb-0">01-5121002</p>
                                    <p>01-5121003</p>
                                </div>
                            </div>
                            <div class="mb-4 d-flex align-items-start">
                                <i class="fas fa-map-marker-alt text-primary fs-3 me-3"></i>
                                <div>
                                    <h6 class="fw-bold">Address</h6>
                                    <p class="mb-0">Sabhytanagar, Lalitpur</p>
                                    <p>(Jhulpakha Marg)</p>
                                </div>
                            </div>
                            <div class="mb-4 d-flex align-items-start">
                                <i class="fas fa-envelope text-primary fs-3 me-3"></i>
                                <div>
                                    <h6 class="fw-bold">Email</h6>
                                    <p class="mb-0">middlepointschool2056@gmail.com</p>
                                </div>
                            </div>
                            <div class="text-center text-md-start">
                                <a href="mailto:middlepointschool2056@gmail.com" class="btn btn-primary btn-lg px-5 mt-3">Contact Us</a>
                            </div>
                        </div>
                        <!-- Map Section -->
                        <div class="col-md-6">
                            <div class="rounded overflow-hidden w-100" style="height: 300px;">
                                <iframe class="w-100 h-100 border-0 rounded" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d282.4682137983999!2d85.3139412!3d27.6592598!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb19d5494dfc09%3A0xc8c43ec04f76f3f9!2sMiddle%20Point%20English%20Boarding%20High%20School!5e0!3m2!1sen!2snp!4v1700000000000!5m2!1sen!2snp" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('notificationDropdown').addEventListener('click', function () {
        fetch('mark_notifications_read.php')
            .then(response => {
                if (response.ok) {
                    console.log('Notifications marked as read.');
                    // Optionally reload or update the badge dynamically
                }
            })
            .catch(err => console.error('Error:', err));
    });
</script>

<?php include 'footer.php'; ?>

</body>
</html>
