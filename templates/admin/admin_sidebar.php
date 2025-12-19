<div class="admin-sidebar bg-light p-3 me-4" style="width: 250px; min-height: 70vh; border-radius: 8px;">
    <h5 class="mb-3">Admin Menu</h5>
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-primary w-100 text-start" href="index.php?page=admin">
                <i class="bi bi-house-door"></i> Dashboard
            </a>
        </li>
        <?php if ($userModel->hasPermission($_SESSION['user_id'], 'manage_users')): ?>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-success w-100 text-start" href="index.php?page=admin#users">
                <i class="bi bi-people"></i> Users
            </a>
        </li>
        <?php endif; ?>
        <?php if ($userModel->hasPermission($_SESSION['user_id'], 'manage_properties')): ?>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-warning w-100 text-start" href="index.php?page=admin#properties">
                <i class="bi bi-house-door"></i> Properties
            </a>
        </li>
        <?php endif; ?>
        <?php if ($userModel->hasPermission($_SESSION['user_id'], 'manage_bookings')): ?>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-info w-100 text-start" href="index.php?page=admin#bookings">
                <i class="bi bi-calendar-check"></i> Bookings
            </a>
        </li>
        <?php endif; ?>
        <?php if ($userModel->hasPermission($_SESSION['user_id'], 'manage_bookings')): ?>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-warning w-100 text-start" href="index.php?page=admin#invoices">
                <i class="bi bi-receipt"></i> Invoices
            </a>
        </li>
        <?php endif; ?>
        <?php if ($userModel->hasPermission($_SESSION['user_id'], 'manage_users')): ?>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-secondary w-100 text-start" href="index.php?page=admin#messages">
                <i class="bi bi-envelope"></i> Messages
            </a>
        </li>
        <?php endif; ?>
        <?php if ($userModel->hasPermission($_SESSION['user_id'], 'manage_users')): ?>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-primary w-100 text-start" href="index.php?page=admin#user_management">
                <i class="bi bi-gear"></i> User Management
            </a>
        </li>
        <?php endif; ?>
        <?php if ($userModel->hasPermission($_SESSION['user_id'], 'manage_users')): ?>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-success w-100 text-start" href="index.php?page=add_user">
                <i class="bi bi-person-plus"></i> Add User
            </a>
        </li>
        <?php endif; ?>
        <?php if ($userModel->hasPermission($_SESSION['user_id'], 'manage_properties')): ?>
        <li class="nav-item">
            <a class="nav-link btn btn-outline-warning w-100 text-start" href="index.php?page=add_property">
                <i class="bi bi-house-plus"></i> Add Property
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-primary w-100 text-start" href="index.php?page=tenants">
                <i class="bi bi-person-lines-fill"></i> Tenants
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-secondary w-100 text-start" href="index.php?page=maintenance">
                <i class="bi bi-tools"></i> Maintenance
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-info w-100 text-start" href="index.php?page=owner_dashboard">
                <i class="bi bi-bar-chart"></i> Owner Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-success w-100 text-start" href="index.php?page=leads">
                <i class="bi bi-graph-up"></i> Leads
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-warning w-100 text-start" href="index.php?page=documents">
                <i class="bi bi-file-earmark"></i> Documents
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-danger w-100 text-start" href="index.php?page=reports">
                <i class="bi bi-clipboard-data"></i> Reports
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link btn btn-outline-secondary w-100 text-start" href="index.php?page=messages">
                <i class="bi bi-envelope"></i> Messages
            </a>
        </li>
    </ul>
</div>