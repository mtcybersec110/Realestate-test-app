<?php include 'header.php'; ?>
<h1>Book Viewing for <?php echo htmlspecialchars($property['title']); ?></h1>
<form method="post">
    <div class="mb-3">
        <label for="booking_date" class="form-label">Preferred Date and Time</label>
        <input type="datetime-local" class="form-control" id="booking_date" name="booking_date" required>
    </div>
    <button type="submit" class="btn btn-primary">Submit Booking</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>
<?php include 'footer.php'; ?>