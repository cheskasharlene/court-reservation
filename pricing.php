<?php
$pricing = [
    [
        'name' => 'Elite Basketball Court',
        'type' => 'Indoor Hardwood',
        'hourly' => '$65 / hr',
        'peak' => '$80 / hr (5 PM - 10 PM)',
        'off_peak' => '$55 / hr (10 PM - 5 PM)',
    ],
    [
        'name' => 'Premier Tennis Court',
        'type' => 'Outdoor Hard Court',
        'hourly' => '$45 / hr',
        'peak' => '$55 / hr (4 PM - 9 PM)',
        'off_peak' => '$35 / hr (9 PM - 4 PM)',
    ],
    [
        'name' => 'Club Badminton Hall',
        'type' => 'Indoor Climate-Controlled',
        'hourly' => '$30 / hr',
        'peak' => '$40 / hr (6 PM - 11 PM)',
        'off_peak' => '$25 / hr (11 PM - 6 PM)',
    ],
];
?>

<section id="pricing" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.3em;">Court Rates</p>
            <h2 class="display-6 fw-bold mb-2">Court Rates</h2>
            <p class="text-secondary mb-0">Flexible pricing for every sport and time of day.</p>
        </div>

        <div class="row g-4 row-cols-1 row-cols-md-3">
            <?php foreach ($pricing as $plan): ?>
                <div class="col">
                    <div class="card h-100 border-0 shadow-lg rounded-4">
                        <div class="card-body p-4 d-flex flex-column">
                            <p class="text-success fw-semibold text-uppercase mb-1"><?php echo $plan['type']; ?></p>
                            <h4 class="fw-bold mb-3"><?php echo $plan['name']; ?></h4>
                            <p class="display-6 fw-bold text-dark mb-3"><?php echo $plan['hourly']; ?></p>
                            <ul class="list-unstyled text-secondary mb-4 flex-grow-1">
                                <li class="mb-2"><i class="bi bi-clock-history text-warning me-2"></i>Peak: <?php echo $plan['peak']; ?></li>
                                <li class="mb-2"><i class="bi bi-sunrise text-warning me-2"></i>Off-Peak: <?php echo $plan['off_peak']; ?></li>
                                <li class="mb-2"><i class="bi bi-check-circle text-warning me-2"></i>Instant confirmation</li>
                                <li><i class="bi bi-credit-card text-warning me-2"></i>Secure payments</li>
                            </ul>
                            <a href="#reservation" class="btn btn-warning text-dark fw-semibold w-100">Reserve Now</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

