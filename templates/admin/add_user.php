<?php include __DIR__ . '/../header.php'; ?>
<div class="d-flex">
    <?php include 'admin_sidebar.php'; ?>
    <div class="flex-fill p-3">
        <h1>Add New User</h1>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <input type="text" class="form-control" id="role" name="role" value="user" required>
            </div>
            <button type="submit" class="btn btn-primary">Add User</button>
            <a href="index.php?page=admin" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>