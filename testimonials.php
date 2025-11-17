<?php
$testimonials = [
    [
        'name' => 'Alex Morgan',
        'photo' => 'https://randomuser.me/api/portraits/women/65.jpg',
        'rating' => 5,
        'text' => 'Booking a court takes less than a minute now. The AI suggestions always pick the perfect slot for my team.',
    ],
    [
        'name' => 'Jordan Lee',
        'photo' => 'https://randomuser.me/api/portraits/men/32.jpg',
        'rating' => 4,
        'text' => 'Real-time availability is a game changer. I can see which courts are free without calling anyone.',
    ],
    [
        'name' => 'Priya Patel',
        'photo' => 'https://randomuser.me/api/portraits/women/12.jpg',
        'rating' => 5,
        'text' => 'Secure payments and instant confirmations make organizing tournaments stress-free.',
    ],
];
?>

<section class="py-5 bg-light" id="testimonials">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.3em;">What Players Say</p>
            <h2 class="display-6 fw-bold mb-2">What Players Say</h2>
            <p class="text-secondary mb-0">Trusted by clubs, teams, and weekend warriors alike.</p>
        </div>

        <div class="row g-4 row-cols-1 row-cols-md-3">
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <img src="<?php echo $testimonial['photo']; ?>" class="rounded-circle me-3" width="56" height="56" alt="<?php echo $testimonial['name']; ?>">
                                <div>
                                    <h6 class="fw-bold mb-0"><?php echo $testimonial['name']; ?></h6>
                                    <div class="text-warning">
                                        <?php for ($i = 0; $i < 5; $i++): ?>
                                            <?php if ($i < $testimonial['rating']): ?>
                                                <i class="bi bi-star-fill"></i>
                                            <?php else: ?>
                                                <i class="bi bi-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            </div>
                            <p class="text-secondary mb-0"><?php echo $testimonial['text']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

