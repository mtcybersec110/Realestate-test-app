<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="mb-4"><?php echo isset($_SESSION['role']) && $_SESSION['role'] === 'admin' ? 'All Leads' : 'My Leads'; ?></h1>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Property</th>
                    <th>Message</th>
                    <th>Date</th>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <th>Owner</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leads as $lead): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($lead['name']); ?></td>
                        <td><?php echo htmlspecialchars($lead['email']); ?></td>
                        <td><?php echo htmlspecialchars($lead['phone'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($lead['property_title']); ?></td>
                        <td><?php echo htmlspecialchars(substr($lead['message'], 0, 50)) . (strlen($lead['message']) > 50 ? '...' : ''); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($lead['created_at'])); ?></td>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <td><?php echo htmlspecialchars($lead['owner_name']); ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>