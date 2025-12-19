<?php include 'header.php'; ?>
<h1>My Bookings</h1>
<?php if (empty($bookings)): ?>
    <p>You have no bookings yet.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Property</th>
                <th>Booking Date</th>
                <th>Status</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?php echo htmlspecialchars($booking['property_title']); ?></td>
                    <td><?php echo $booking['booking_date']; ?></td>
                    <td><?php echo ucfirst($booking['status']); ?></td>
                    <td><?php echo $booking['created_at']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php include 'footer.php'; ?>