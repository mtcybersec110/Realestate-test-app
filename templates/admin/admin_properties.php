<?php
// Admin Properties Section
if ($userModel->hasPermission($_SESSION['user_id'], 'manage_properties')):
?>
<div id="properties-section" class="admin-section">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Properties</h2>
        <a href="index.php?page=add_property" class="btn btn-primary">Add Property</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Owner</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($properties as $property): ?>
                    <tr>
                        <td><?php echo $property['id']; ?></td>
                        <td><?php echo htmlspecialchars($property['title']); ?></td>
                        <td><?php echo htmlspecialchars($property['location']); ?></td>
                        <td>$<?php echo number_format($property['price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($property['username']); ?></td>
                        <td>
                            <a href="index.php?page=edit_property&id=<?php echo $property['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="index.php?page=property&id=<?php echo $property['id']; ?>" class="btn btn-sm btn-info">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>