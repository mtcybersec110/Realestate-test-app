<?php include 'header.php'; ?>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">My Tenants</h1>
        <a href="index.php?page=add_tenant" class="btn btn-primary">Add New Tenant</a>
    </div>
    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Tenant added successfully!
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
                    <th>Property</th>
                    <th>Lease Start</th>
                    <th>Lease End</th>
                    <th>Rent Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tenants as $tenant): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($tenant['name']); ?></td>
                        <td><?php echo htmlspecialchars($tenant['email']); ?></td>
                        <td><?php echo htmlspecialchars($tenant['phone'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($tenant['property_title']); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($tenant['lease_start'])); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($tenant['lease_end'])); ?></td>
                        <td>$<?php echo number_format($tenant['rent_amount'], 2); ?></td>
                        <td>
                            <button class="btn btn-info btn-sm" onclick="viewTenant(<?php echo $tenant['id']; ?>)">View</button>
                            <button class="btn btn-warning btn-sm" onclick="editTenant(<?php echo $tenant['id']; ?>)">Edit</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function viewTenant(id) {
    alert('View tenant details for ID: ' + id);
}

function editTenant(id) {
    alert('Edit tenant for ID: ' + id);
}
</script>

<?php include 'footer.php'; ?>