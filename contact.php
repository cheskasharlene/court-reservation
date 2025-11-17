<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Court Reservation | Contact</title>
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
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="contact.php">Contact</a>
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
        <h1 class="display-5 fw-bold mb-2">Contact Us</h1>
        <p class="lead mb-0">We're here to help with bookings, events, and memberships.</p>
    </div>
</header>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.3em;">Get in touch</p>
                <h2 class="fw-bold mb-4">Reach our team</h2>
                <div class="mb-4">
                    <h6 class="fw-bold text-secondary mb-1"><i class="bi bi-telephone-fill text-warning me-2"></i>Phone</h6>
                    <p class="mb-0 text-secondary">+1 (555) 123-4567</p>
                </div>
                <div class="mb-4">
                    <h6 class="fw-bold text-secondary mb-1"><i class="bi bi-envelope-fill text-warning me-2"></i>Email</h6>
                    <p class="mb-0 text-secondary">support@courtreserve.com</p>
                </div>
                <div class="mb-4">
                    <h6 class="fw-bold text-secondary mb-1"><i class="bi bi-geo-alt-fill text-warning me-2"></i>Address</h6>
                    <p class="mb-0 text-secondary">123 Courtside Ave, Suite 200, Metro City</p>
                </div>
                <div>
                    <h6 class="fw-bold text-secondary mb-2">Follow us</h6>
                    <div class="d-flex gap-3 fs-4 text-dark">
                        <a href="#" class="text-decoration-none text-dark"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-decoration-none text-dark"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-decoration-none text-dark"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="text-decoration-none text-dark"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="p-4 p-lg-5 border rounded-4 shadow-sm bg-light">
                    <h4 class="fw-bold mb-3">Send us a message</h4>
                    <form>
                        <div class="mb-3">
                            <label for="contactName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="contactName" placeholder="Full Name">
                        </div>
                        <div class="mb-3">
                            <label for="contactEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="contactEmail" placeholder="you@example.com">
                        </div>
                        <div class="mb-4">
                            <label for="contactMessage" class="form-label">Message</label>
                            <textarea class="form-control" id="contactMessage" rows="5" placeholder="How can we help?"></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning text-dark fw-semibold px-4 py-2">Send Message</button>
                    </form>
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

