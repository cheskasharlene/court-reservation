<?php
$schedule = [
    ['slot' => '08:00 AM - 09:00 AM', 'status' => 'available'],
    ['slot' => '09:00 AM - 10:00 AM', 'status' => 'reserved'],
    ['slot' => '10:00 AM - 11:00 AM', 'status' => 'available'],
    ['slot' => '11:00 AM - 12:00 PM', 'status' => 'reserved'],
    ['slot' => '12:00 PM - 01:00 PM', 'status' => 'available'],
];
?>

<section id="schedule" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <p class="text-uppercase text-muted fw-semibold mb-2" style="letter-spacing: 0.3em;">Reservation Schedule</p>
            <h2 class="display-6 fw-bold mb-2">Reservation Schedule</h2>
            <p class="text-secondary mb-0">Filter by date, time, and court to find the perfect slot.</p>
        </div>

        <form class="row gy-3 gx-3 align-items-end mb-4">
            <div class="col-md-4">
                <label for="scheduleDate" class="form-label">Date</label>
                <input type="date" class="form-control" id="scheduleDate">
            </div>
            <div class="col-md-4">
                <label for="scheduleTime" class="form-label">Time</label>
                <input type="time" class="form-control" id="scheduleTime">
            </div>
            <div class="col-md-4">
                <label for="scheduleCourt" class="form-label">Court</label>
                <select class="form-select" id="scheduleCourt">
                    <option selected>All Courts</option>
                    <option>Basketball Court A</option>
                    <option>Tennis Court 3</option>
                    <option>Badminton Hall B</option>
                    <option>Futsal Arena 1</option>
                </select>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle shadow-sm bg-white">
                <thead class="table-light">
                <tr>
                    <th scope="col">Time Slot</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($schedule as $entry): ?>
                    <tr>
                        <td><?php echo $entry['slot']; ?></td>
                        <td>
                            <?php if ($entry['status'] === 'available'): ?>
                                <span class="badge bg-success-subtle text-success fw-semibold">Available</span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary fw-semibold">Reserved</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($entry['status'] === 'available'): ?>
                                <a href="#reservation" class="btn btn-warning btn-sm text-dark fw-semibold">Reserve</a>
                            <?php else: ?>
                                <button class="btn btn-outline-secondary btn-sm" disabled>Reserved</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

