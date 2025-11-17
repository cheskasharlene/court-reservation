<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Court Reservation | About</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="https://via.placeholder.com/40x40?text=CR" alt="Court Reservation Logo" class="me-2 rounded-circle">
            <span class="fw-bold">CourtReserve</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="courts.php">Courts</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="schedule.php">Schedule</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#reservation">Reservation</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#pricing">Pricing / Rates</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a href="#login" class="btn btn-outline-light">Login</a>
                <a href="#signup" class="btn btn-warning text-dark fw-semibold">Sign Up</a>
            </div>
        </div>
    </div>
</nav>

<header class="py-5 bg-dark text-white text-center">
    <div class="container">
        <h1 class="display-5 fw-bold mb-2">About the Sports Complex</h1>
        <p class="lead mb-0">Premium facilities, professional maintenance, and community-first service.</p>
    </div>
</header>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.3em;">Our Story</p>
                <h2 class="fw-bold mb-3">Designed for every athlete</h2>
                <p class="text-secondary mb-3">
                    CourtReserve Sports Complex spans over 40,000 square feet of indoor and outdoor space, offering
                    basketball, tennis, badminton, futsal, and pickleball courts under one roof. We host league games,
                    youth training programs, and open-play sessions with real-time bookings and AI-powered scheduling.
                </p>
                <p class="text-secondary mb-4">
                    Our facilities are climate-controlled, equipped with pro-grade flooring, and maintained daily to
                    ensure optimal play conditions—whether you are training for a tournament or playing a casual match.
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <h6 class="fw-bold mb-1"><i class="bi bi-clock-history text-warning me-2"></i>Operating Hours</h6>
                            <p class="mb-0 text-secondary">Mon–Sun: 6 AM – 12 AM</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <h6 class="fw-bold mb-1"><i class="bi bi-tools text-warning me-2"></i>Maintenance</h6>
                            <p class="mb-0 text-secondary">Daily sanitation • Deep clean every Monday 1 AM – 4 AM</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.8354345091913!2d144.9556513152939!3d-37.81732397975137!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0xf577c0f3c2a4!2sMarvel%20Stadium!5e0!3m2!1sen!2sus!4v1614286417260!5m2!1sen!2sus"
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"
></script>
</body>
</html>

