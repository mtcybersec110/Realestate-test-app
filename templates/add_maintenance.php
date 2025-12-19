<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="mb-4">Submit Maintenance Request</h1>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="index.php?page=add_maintenance">
        <div class="mb-3">
            <label for="property_id" class="form-label">Property</label>
            <select class="form-select" id="property_id" name="property_id" required>
                <option value="">Select a property</option>
                <?php foreach ($properties as $property): ?>
                    <option value="<?php echo $property['id']; ?>"><?php echo htmlspecialchars($property['title']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4" required placeholder="Describe the maintenance issue..."></textarea>
        </div>
        <div class="mb-3">
            <label for="priority" class="form-label">Priority</label>
            <select class="form-select" id="priority" name="priority">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Submit Request</button>
        <a href="index.php?page=maintenance" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include 'footer.php'; ?>