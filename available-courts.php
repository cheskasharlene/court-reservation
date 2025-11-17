<?php
$courts = [
    [
        'name' => 'Basketball Court A',
        'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=900&q=80',
        'location' => 'Downtown Sports Complex',
        'details' => 'Full-size indoor court • Up to 12 players',
    ],
    [
        'name' => 'Tennis Court 3',
        'image' => 'https://images.unsplash.com/photo-1508255139162-e1f7b7288ab7?auto=format&fit=crop&w=900&q=80',
        'location' => 'Lakeside Club',
        'details' => 'Outdoor hard court • Singles & doubles',
    ],
    [
        'name' => 'Badminton Hall B',
        'image' => 'https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&w=900&q=80',
        'location' => 'Eastside Recreation Center',
        'details' => '4 indoor lanes • Climate controlled',
    ],
    [
        'name' => 'Futsal Arena 1',
        'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=900&q=80',
        'location' => 'Metro Sports Hub',
        'details' => 'Synthetic turf • Up to 10 players',
    ],
];
?>

<section id="courts" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.3em;">Available Courts</p>
            <h2 class="display-6 fw-bold mb-2">Available Courts</h2>
            <p class="text-secondary mb-0">Choose your preferred sport and location.</p>
        </div>

        <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xxl-4">
            <?php foreach ($courts as $court): ?>
                <div class="col">
                    <div class="card court-card h-100 shadow-sm border-0">
                        <img src="<?php echo $court['image']; ?>" class="card-img-top" alt="<?php echo $court['name']; ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold mb-2"><?php echo $court['name']; ?></h5>
                            <p class="text-muted mb-1">
                                <i class="bi bi-geo-alt-fill text-warning me-1"></i><?php echo $court['location']; ?>
                            </p>
                            <p class="text-secondary flex-grow-1"><?php echo $court['details']; ?></p>
                            <a href="#reservation" class="btn btn-outline-dark mt-2">Check Availability</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

