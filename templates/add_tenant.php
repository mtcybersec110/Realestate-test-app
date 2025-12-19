<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="mb-4">Add New Tenant</h1>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="index.php?page=add_tenant">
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
            <label for="name" class="form-label">Tenant Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="tel" class="form-control" id="phone" name="phone">
        </div>
        <div class="mb-3">
            <label for="lease_start" class="form-label">Lease Start Date</label>
            <input type="date" class="form-control" id="lease_start" name="lease_start" required>
        </div>
        <div class="mb-3">
            <label for="lease_end" class="form-label">Lease End Date</label>
            <input type="date" class="form-control" id="lease_end" name="lease_end" required>
        </div>
        <div class="mb-3">
            <label for="rent_amount" class="form-label">Monthly Rent Amount</label>
            <input type="number" step="0.01" class="form-control" id="rent_amount" name="rent_amount" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Tenant</button>
        <a href="index.php?page=tenants" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include 'footer.php'; ?>