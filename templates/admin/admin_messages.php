<?php
// Admin Messages Section
if ($userModel->hasPermission($_SESSION['user_id'], 'manage_users')):
?>
<div id="messages-section" class="admin-section" style="display: none;">
    <h2>Admin Messages</h2>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>From</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $message): ?>
                    <tr>
                        <td><?php echo $message['id']; ?></td>
                        <td><?php echo htmlspecialchars($message['sender_username']); ?> → <?php echo htmlspecialchars($message['receiver_username']); ?></td>
                        <td><?php echo htmlspecialchars(substr($message['message_text'], 0, 50)) . (strlen($message['message_text']) > 50 ? '...' : ''); ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($message['sent_at'])); ?></td>
                        <td>
                            <a href="index.php?page=mark_read&id=<?php echo $message['id']; ?>" class="btn btn-sm btn-success">Mark Read</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>