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
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-home"></i> RealEstate Pro
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=search">Search</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=add_property">Add Property</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=my_bookings">My Bookings</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=profile">My Profile</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=favorites">My Favorites</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=my_invoices">My Invoices</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=tenants">Tenants</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=maintenance">Maintenance</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=owner_dashboard">Owner Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=leads">Leads</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=documents">Documents</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=reports">Reports</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=messages">Messages</a>
                        </li>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'moderator'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=moderate">Moderate</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <button id="theme-toggle" class="btn btn-outline-light ms-3">
                    <i class="fas fa-moon"></i>
                </button>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=admin">Admin</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=logout">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=login">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=register">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">