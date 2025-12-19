<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://hcaptcha.com/1/api.js" async defer></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        :root {
            --bg-color: #f8f9fa;
            --text-color: #212529;
            --navbar-bg: #343a40;
            --card-bg: #ffffff;
            --border-color: #dee2e6;
        }
        [data-theme="dark"] {
            --bg-color: #121212;
            --text-color: #ffffff;
            --navbar-bg: #1f1f1f;
            --card-bg: #1e1e1e;
            --border-color: #333333;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
        }
        .navbar {
            background-color: var(--navbar-bg) !important;
        }
        .card {
            background-color: var(--card-bg);
            border-color: var(--border-color);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            transition: color 0.3s ease;
        }
        .navbar-brand:hover {
            color: #007bff !important;
        }
        .nav-link {
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .nav-link:hover {
            color: #007bff !important;
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border-radius: 8px;
        }
        .dropdown-item {
            padding: 10px 20px;
            transition: background-color 0.3s ease;
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
        }
        .dropdown-item i {
            width: 16px;
        }
        .btn-outline-light:hover {
            background-color: #007bff;
            border-color: #007bff;
        }
        .navbar-toggler {
            border: none;
        }
        .navbar-toggler:focus {
            box-shadow: none;
        }
        .admin-navbar {
            border-bottom: 3px solid #dc3545;
        }
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background-color: var(--navbar-bg);
                padding: 1rem;
                border-radius: 8px;
                margin-top: 1rem;
            }
            .dropdown-menu {
                background-color: transparent;
                border: none;
                box-shadow: none;
            }
            .dropdown-item {
                color: var(--text-color) !important;
            }
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .property-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .property-img {
            height: 200px;
            object-fit: cover;
        }
        .favorite-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0,0,0,0.5);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }
        .favorite-btn:hover {
            background: rgba(0,0,0,0.7);
        }
        .btn-custom {
            border-radius: 25px;
            padding: 10px 20px;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow sticky-top<?php echo (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? ' admin-navbar' : ''; ?>">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-home text-primary me-2"></i>RealEstate Pro
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <span class="badge bg-danger ms-2">ADMIN</span>
                <?php endif; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=search">
                            <i class="fas fa-search me-1"></i>Search Properties
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <!-- Admin Navigation -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="adminUsersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-users-cog me-1"></i>User Management
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="adminUsersDropdown">
                                    <li><a class="dropdown-item" href="index.php?page=admin">
                                        <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=admin#users">
                                        <i class="fas fa-users me-2"></i>Manage Users
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=add_user">
                                        <i class="fas fa-user-plus me-2"></i>Add User
                                    </a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="adminPropertiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-building me-1"></i>Properties
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="adminPropertiesDropdown">
                                    <li><a class="dropdown-item" href="index.php?page=admin#properties">
                                        <i class="fas fa-list me-2"></i>All Properties
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=add_property">
                                        <i class="fas fa-plus-circle me-2"></i>Add Property
                                    </a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="adminOperationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-cogs me-1"></i>Operations
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="adminOperationsDropdown">
                                    <li><a class="dropdown-item" href="index.php?page=admin#bookings">
                                        <i class="fas fa-calendar-check me-2"></i>Bookings
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=admin#invoices">
                                        <i class="fas fa-receipt me-2"></i>Invoices
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=admin#messages">
                                        <i class="fas fa-envelope me-2"></i>Messages
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=leads">
                                        <i class="fas fa-bullseye me-2"></i>Leads
                                    </a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <!-- Regular User Navigation -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="propertiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-building me-1"></i>Properties
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="propertiesDropdown">
                                    <li><a class="dropdown-item" href="index.php?page=add_property">
                                        <i class="fas fa-plus-circle me-2"></i>Add Property
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=favorites">
                                        <i class="fas fa-heart me-2"></i>My Favorites
                                    </a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="bookingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-calendar-check me-1"></i>Bookings
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="bookingsDropdown">
                                    <li><a class="dropdown-item" href="index.php?page=my_bookings">
                                        <i class="fas fa-list me-2"></i>My Bookings
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=tenants">
                                        <i class="fas fa-users me-2"></i>Tenants
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=maintenance">
                                        <i class="fas fa-tools me-2"></i>Maintenance
                                    </a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="financialDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-dollar-sign me-1"></i>Financial
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="financialDropdown">
                                    <li><a class="dropdown-item" href="index.php?page=my_invoices">
                                        <i class="fas fa-receipt me-2"></i>My Invoices
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=owner_dashboard">
                                        <i class="fas fa-chart-line me-2"></i>Owner Dashboard
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=reports">
                                        <i class="fas fa-chart-bar me-2"></i>Reports
                                    </a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="businessDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-briefcase me-1"></i>Business
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="businessDropdown">
                                    <li><a class="dropdown-item" href="index.php?page=leads">
                                        <i class="fas fa-bullseye me-2"></i>Leads
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=documents">
                                        <i class="fas fa-file-alt me-2"></i>Documents
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?page=messages">
                                        <i class="fas fa-envelope me-2"></i>Messages
                                    </a></li>
                                </ul>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <!-- Search Bar -->
                <form class="d-flex me-3" action="index.php" method="GET">
                    <input type="hidden" name="page" value="search">
                    <input class="form-control me-2" type="search" name="q" placeholder="Search properties..." aria-label="Search" style="min-width: 200px;">
                    <button class="btn btn-outline-light" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <!-- Theme Toggle -->
                <button id="theme-toggle" class="btn btn-outline-light me-3" title="Toggle Dark Mode">
                    <i class="fas fa-moon"></i>
                </button>

                <!-- User Menu -->
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- User Profile Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i>
                                <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="index.php?page=profile">
                                    <i class="fas fa-user-edit me-2"></i>My Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="index.php?page=logout">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=login">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=register">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">