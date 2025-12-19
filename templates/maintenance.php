<?php include 'header.php'; ?>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0"><?php echo isset($_SESSION['role']) && $_SESSION['role'] === 'admin' ? 'All Maintenance Requests' : 'My Maintenance Requests'; ?></h1>
        <a href="index.php?page=add_maintenance" class="btn btn-primary">Submit New Request</a>
    </div>
    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Maintenance request submitted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['updated']) && $_GET['updated'] == '1'): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            Status updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Property</th>
                    <th>Description</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Requester</th>
                    <th>Vendor</th>
                    <th>Created</th>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <th>Status</th>
                        <th>Assign Vendor</th>
                    <?php endif ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?php echo $request['id']; ?></td>
                        <td><?php echo htmlspecialchars($request['property_title']); ?></td>
                        <td><?php echo htmlspecialchars(substr($request['description'], 0, 50)) . (strlen($request['description']) > 50 ? '...' : ''); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $request['priority'] == 'high' ? 'danger' : ($request['priority'] == 'medium' ? 'warning' : 'secondary'); ?>">
                                <?php echo ucfirst($request['priority']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo $request['status'] == 'completed' ? 'success' : ($request['status'] == 'in_progress' ? 'primary' : 'secondary'); ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $request['status'])); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($request['requester_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($request['vendor_name'] ?? 'Unassigned'); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($request['created_at'])); ?></td>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <td>
                                <form method="POST" action="index.php?page=update_maintenance_status" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo $request['id']; ?>">
                                    <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                        <option value="pending" <?php echo $request['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="in_progress" <?php echo $request['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="completed" <?php echo $request['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="index.php?page=assign_vendor" class="d-inline">
                                    <input type="hidden" name="maintenance_id" value="<?php echo $request['id']; ?>">
                                    <select name="vendor_id" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                        <option value="">Unassign</option>
                                        <?php
                                        // Assuming vendors are passed or fetched
                                        $vendors = $vendorModel->getAll(); // Need to pass or fetch
                                        foreach ($vendors as $vendor): ?>
                                            <option value="<?php echo $vendor['id']; ?>" <?php echo $request['assigned_vendor'] == $vendor['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($vendor['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>