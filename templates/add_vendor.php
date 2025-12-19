<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="mb-4">Add Vendor</h1>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="index.php?page=add_vendor">
        <div class="mb-3">
            <label for="name" class="form-label">Vendor Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email">
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="tel" class="form-control" id="phone" name="phone">
        </div>
        <div class="mb-3">
            <label for="specialty" class="form-label">Specialty</label>
            <input type="text" class="form-control" id="specialty" name="specialty" placeholder="e.g., Plumbing, Electrical">
        </div>
        <button type="submit" class="btn btn-primary">Add Vendor</button>
        <a href="index.php?page=vendors" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include 'footer.php'; ?>