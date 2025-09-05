<?php
  // events.php
  session_start();
  require 'db_connection.php';
  $pageTitle = "Events - Middle Point School";

  // Fetch all events
  $query = "SELECT * FROM Events ORDER BY event_date DESC";
  $result = mysqli_query($conn, $query);

  // Fetch upcoming events (limit to 3)
  $upcoming_query = "SELECT * FROM Events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3";
  $upcoming_result = mysqli_query($conn, $upcoming_query);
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
    <section class="hero-section" style="background: url('events-banner.jpg') no-repeat center center/cover; height: 80vh; position: relative;">
        <div class="overlay" style="position: absolute; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5);"></div>
        <div class="hero-content text-center text-white" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
            <h1 class="display-4 fw-bold">School Events</h1>
            <p class="lead">Stay updated with our latest activities and happenings.</p>
            <a href="index.php" class="btn btn-primary btn-lg mt-3">Home</a>
        </div>
    </section>
    
    <main class="container-fluid my-5 px-5">
    <section class="events-section text-left w-100 my-5">
        <h1 class="fw-light text-center">
            MPEBS <span class="fw-bold text-primary">Events.</span>
        </h1>
        <p class="lead text-left text-muted mx-auto" style="max-width: 800px;">
            At <span class="fw-bold">Middle Point School</span>, we believe that education extends beyond the classroom. 
            Our school events are designed to ignite creativity, foster teamwork, and build leadership skills 
            among students. From academic competitions to cultural celebrations, each event is an opportunity 
            for students to learn, explore, and grow in a fun and dynamic environment.
        </p>

        <p class="lead text-left text-muted mx-auto" style="max-width: 800px;">
            Throughout the year, we organize science fairs, sports tournaments, art exhibitions, talent shows, 
            and educational seminars all aimed at providing a holistic learning experience. 
            Whether it's participating in inter-school competitions, volunteering for community projects, or 
            engaging in interactive workshops, our students get the chance to showcase their skills and 
            discover new passions.
        </p>

        <p class="lead text-left text-muted mx-auto" style="max-width: 800px;">
            Stay updated with our upcoming events and be a part of an exciting journey of knowledge, 
            creativity, and celebration. Every event at Middle Point School is a moment to cherish, 
            a lesson to learn, and a story to remember. 
        </p>
    </section>

      <!-- Upcoming Events Section -->
        <section class="upcoming-events my-5">
            <h3 class="fw-bold text-center text-primary">🔥 Upcoming Events</h3>
            <p class="text-center text-muted">Exciting activities and celebrations await! Stay updated with what's coming next at Middle Point School.</p>
            
            <div class="row">
                <?php if (mysqli_num_rows($upcoming_result) > 0): ?>
                    <?php while ($event = mysqli_fetch_assoc($upcoming_result)): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card event-card border-0 shadow-lg position-relative overflow-hidden" 
                                style="background: url('event-image.jpg') no-repeat center center/cover; height: 320px; border-radius: 15px;">
                                
                                <!-- Dark Overlay for Readability -->
                                <div class="overlay" style="position: absolute; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); border-radius: 15px;"></div>

                                <!-- Event Details -->
                                <div class="card-body position-absolute text-white text-center d-flex flex-column align-items-center justify-content-center"
                                    style="top: 0; left: 0; width: 100%; height: 100%;">
                                    
                                    <!-- Date Badge -->
                                    <span class="badge bg-danger fs-6 px-3 py-2 mb-3 shadow-lg" style="border-radius: 50px;">
                                        <i class="fas fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($event['event_date'])); ?>
                                    </span>

                                    <!-- Event Title -->
                                    <h3 class="fw-bold text-uppercase text-light mb-2"
                                        style="text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.7); font-size: 1.8rem;">
                                        <?php echo htmlspecialchars($event['title']); ?>
                                    </h3>

                                    <!-- Event Description -->
                                    <p class="small text-light fst-italic" style="max-width: 80%;">
                                        "<?php echo htmlspecialchars(substr($event['description'], 0, 100)); ?>..."
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center text-muted">No upcoming events at the moment. Stay tuned!</p>
                <?php endif; ?>
            </div>
        </section>

            <!-- All Events Listing -->
            <section class="container my-5">
                <h3 class="fw-bold text-center text-primary">🎉 All Events</h3>
                <p class="text-center text-muted">Explore past and present events at Middle Point School.</p>

                <div class="row">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($event = mysqli_fetch_assoc($result)): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card shadow-lg border-0" style="border-radius: 12px;">
                                    <!-- Event Header with Date Badge -->
                                    <div class="card-header bg-primary text-white position-relative" 
                                        style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                                        <span class="badge bg-danger position-absolute top-0 start-50 translate-middle mt-2 px-3 py-2"
                                            style="font-size: 14px; border-radius: 50px;">
                                            <i class="fas fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($event['event_date'])); ?>
                                        </span>
                                        <h4 class="fw-bold mt-4 text-center text-uppercase"><?php echo htmlspecialchars($event['title']); ?></h4>
                                    </div>

                                    <!-- Event Body -->
                                    <div class="card-body text-center">
                                        <p class="text-muted small"><?php echo htmlspecialchars($event['description']); ?></p>
                                    </div>

                                    <!-- Card Footer with Icon -->
                                    <div class="card-footer bg-light text-center">
                                        <small class="text-muted"><i class="fas fa-clock"></i> Event Date: <?php echo date('F j, Y', strtotime($event['event_date'])); ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center text-muted">No events available.</p>
                    <?php endif; ?>
                </div>
            </section>

    </main>
    
    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
