<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="mb-4">Upload Document</h1>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="index.php?page=upload_document" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Document Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Document Type</label>
            <select class="form-select" id="type" name="type" required>
                <option value="lease">Lease Agreement</option>
                <option value="background_check">Background Check</option>
                <option value="insurance">Insurance</option>
                <option value="other">Other</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="tenant_id" class="form-label">Related Tenant (Optional)</label>
            <select class="form-select" id="tenant_id" name="tenant_id">
                <option value="">None</option>
                <?php foreach ($tenants as $tenant): ?>
                    <option value="<?php echo $tenant['id']; ?>"><?php echo htmlspecialchars($tenant['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="property_id" class="form-label">Related Property (Optional)</label>
            <select class="form-select" id="property_id" name="property_id">
                <option value="">None</option>
                <?php foreach ($properties as $property): ?>
                    <option value="<?php echo $property['id']; ?>"><?php echo htmlspecialchars($property['title']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="document" class="form-label">File</label>
            <input type="file" class="form-control" id="document" name="document" accept=".pdf,.doc,.docx,.jpg,.png" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
        <a href="index.php?page=documents" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include 'footer.php'; ?>