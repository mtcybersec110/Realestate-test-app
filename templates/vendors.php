<?php include 'header.php'; ?>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Vendors</h1>
        <a href="index.php?page=add_vendor" class="btn btn-primary">Add Vendor</a>
    </div>
    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Vendor added successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Specialty</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vendors as $vendor): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($vendor['name']); ?></td>
                        <td><?php echo htmlspecialchars($vendor['email'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($vendor['phone'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($vendor['specialty'] ?? 'N/A'); ?></td>
                        <td>
                            <button class="btn btn-info btn-sm" onclick="editVendor(<?php echo $vendor['id']; ?>)">Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteVendor(<?php echo $vendor['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function editVendor(id) {
    alert('Edit vendor ID: ' + id);
}

function deleteVendor(id) {
    if (confirm('Are you sure?')) {
        // Implement delete
    }
}
</script>

<?php include 'footer.php'; ?>