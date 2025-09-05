<?php
// contact.php - Contact page for Middle Point School
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Middle Point School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .contact-section {
            background: #f8f9fa;
            padding: 60px 0;
        }
        .contact-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .form-control:focus {
            border-color: #ffc107;
            box-shadow: 0px 0px 8px rgba(255, 193, 7, 0.5);
        }
        .info-box {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .info-box i {
            font-size: 40px;
            color: #ffc107;
        }
    </style>
</head>
<body>
    
    <?php include 'nav.php'; ?>

    <!-- Contact Info Section -->
    <section class="container text-center my-5">
        <h2 class="text-primary fw-bold">We’d Love to Hear from You!</h2>
        <p class="lead">Reach out to us for any queries, admissions, or collaborations.</p>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="info-box bg-white p-4">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5 class="fw-bold mt-3">Our Location</h5>
                    <p>Sabhytanagar, Lalitpur, Jhulpakha Marg</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box bg-white p-4">
                    <i class="fas fa-phone"></i>
                    <h5 class="fw-bold mt-3">Call Us</h5>
                    <p>01-5121002 | 01-5121003</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box bg-white p-4">
                    <i class="fas fa-envelope"></i>
                    <h5 class="fw-bold mt-3">Email Us</h5>
                    <p>middlepointschool2056@gmail.com</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-box p-4">
                        <h3 class="text-center text-primary mb-4">Get in Touch</h3>
                        <form action="contact_process.php" method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="4" placeholder="Your Message" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Google Maps Embed -->
    <section class="container my-5">
        <h3 class="text-center text-primary mb-4">Find Us on the Map</h3>
        <div class="ratio ratio-16x9">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.0912247698293!2d-122.41941568500109!3d37.774929979758634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808f7e4dfb1a6b7f%3A0x3b0d7b77a0a5c9e5!2sMiddle%20Point%20School!5e0!3m2!1sen!2sus!4v1628262517297!5m2!1sen!2sus" allowfullscreen></iframe>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
