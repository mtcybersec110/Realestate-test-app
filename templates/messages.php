<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="text-center mb-4">
        <i class="fas fa-envelope"></i> Messages
    </h1>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <h3>Inbox</h3>
            <?php if (empty($messages)): ?>
                <p>No messages yet.</p>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="card mb-3 <?php echo !$msg['is_read'] ? 'border-primary' : ''; ?>">
                        <div class="card-body">
                            <h5 class="card-title">From: <?php echo htmlspecialchars($msg['sender_username']); ?></h5>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($msg['message_text'])); ?></p>
                            <small class="text-muted"><?php echo date('F j, Y H:i', strtotime($msg['sent_at'])); ?></small>
                            <?php if (!$msg['is_read']): ?>
                                <a href="index.php?page=mark_read&id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-outline-primary ms-2">Mark as Read</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="col-md-4">
            <h3>Send Message</h3>
            <form method="post">
                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <div class="h-captcha" data-sitekey="<?php echo getenv('RECAPTCHA_SITE_KEY'); ?>"></div>
                </div>
                <button type="submit" class="btn btn-primary">Send to Admin</button>
            </form>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>