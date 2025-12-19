<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use App\Models\User;
use App\Models\Property;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Message;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\Maintenance;
use App\Models\Lead;
use App\Models\Document;
use App\Models\Vendor;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

session_start();

// Enforce HTTPS
if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on') {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}

// Initialize security logger
$logger = new Logger('security');
$logger->pushHandler(new StreamHandler(__DIR__ . '/../logs/security.log', Logger::WARNING));

$db = Database::getInstance()->getConnection();
$userModel = new User($db);
$propertyModel = new Property($db);
$bookingModel = new Booking($db);
$reviewModel = new Review($db);
$messageModel = new Message($db);
$invoiceModel = new Invoice($db);
$roleModel = new Role($db);
$permissionModel = new Permission($db);
$tenantModel = new Tenant($db);
$maintenanceModel = new Maintenance($db);
$leadModel = new Lead($db);
$documentModel = new Document($db);
$vendorModel = new Vendor($db);

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        include __DIR__ . '/../templates/home.php';
        break;
    case 'search':
        $query = $_GET['q'] ?? '';
        $min_price = (float)($_GET['min_price'] ?? 0);
        $max_price = (float)($_GET['max_price'] ?? 0);
        $location = $_GET['location'] ?? '';
        $bedrooms = (int)($_GET['bedrooms'] ?? 0);
        $bathrooms = (int)($_GET['bathrooms'] ?? 0);
        $property_type = $_GET['property_type'] ?? '';
        $order_by = $_GET['order_by'] ?? 'created_at DESC';
        $properties = $propertyModel->search($query, $min_price > 0 ? $min_price : null, $max_price > 0 ? $max_price : null, $location, $bedrooms > 0 ? $bedrooms : null, $bathrooms > 0 ? $bathrooms : null, $property_type ?: null, $order_by);
        include __DIR__ . '/../templates/search.php';
        break;
    case 'profile':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $user = $userModel->findById($_SESSION['user_id']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [];
            $data['username'] = $_POST['username'] ?? '';
            $data['name'] = $_POST['name'] ?? '';
            $data['email'] = $_POST['email'] ?? '';
            if (!empty($_POST['password'])) {
                $data['password'] = $_POST['password'];
            }
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../uploads/avatars/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $fileName = uniqid() . '_' . basename($_FILES['avatar']['name']);
                $filePath = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $filePath)) {
                    $data['avatar_path'] = 'uploads/avatars/' . $fileName;
                }
            }
            if ($userModel->updateProfile($_SESSION['user_id'], $data)) {
                $success = 'Profile updated successfully!';
                $user = $userModel->findById($_SESSION['user_id']); // Refresh user data
            } else {
                $error = 'Failed to update profile.';
            }
        }
        include __DIR__ . '/../templates/profile.php';
        break;
    case 'favorites':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $favorites = $userModel->getFavorites($_SESSION['user_id']);
        include __DIR__ . '/../templates/favorites.php';
        break;
    case 'my_bookings':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $bookings = $bookingModel->getByUser($_SESSION['user_id']);
        include __DIR__ . '/../templates/my_bookings.php';
        break;
    case 'property':
        $id = (int)($_GET['id'] ?? 0);
        $property = $propertyModel->findById($id);
        if (!$property) {
            include __DIR__ . '/../templates/404.php';
            break;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            if (isset($_POST['booking_date'])) {
                $booking_date = $_POST['booking_date'] ?? '';
                $message = $_POST['message'] ?? '';
                $bookingId = $bookingModel->create($_SESSION['user_id'], $id, $booking_date, $message);
                if ($bookingId) {
                    $user = $userModel->findById($_SESSION['user_id']);
                    // Send email confirmation
                    $subject = "Booking Confirmation - " . $property['title'];
                    $body = "Dear " . ($user['name'] ?? $user['username']) . ",\n\nYour booking request for " . $property['title'] . " on " . $booking_date . " has been submitted.\n\nMessage: " . $message . "\n\nWe will contact you soon.\n\nBest regards,\nReal Estate Team";
                    mail($user['email'], $subject, $body);
                    $success = 'Booking request submitted successfully! A confirmation email has been sent.';
                } else {
                    $error = 'Failed to submit booking request.';
                }
            } elseif (isset($_POST['rating'])) {
                $rating = (int)$_POST['rating'];
                $review_text = $_POST['review_text'] ?? '';
                if ($reviewModel->create($_SESSION['user_id'], $id, $rating, $review_text)) {
                    $success = 'Review submitted successfully!';
                } else {
                    $error = 'Failed to submit review.';
                }
            }
        }
        $reviews = $reviewModel->getByProperty($id);
        $averageRating = $reviewModel->getAverageRating($id);
        include __DIR__ . '/../templates/property.php';
        break;
    case 'login':
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (($_SESSION['login_attempts'] ?? 0) >= 5) {
                $error = 'Too many failed attempts. Please try again later.';
                $logger->warning('Too many login attempts', ['ip' => $_SERVER['REMOTE_ADDR'], 'email' => $_POST['email'] ?? 'unknown']);
            } else {
                $email = $_POST['email'];
                $password = $_POST['password'];
                $user = $userModel->findByEmail($email);
                if ($user) {
                    if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
                        $error = 'Account locked due to too many failed attempts. Try again later.';
                        $logger->warning('Login attempt on locked account', ['ip' => $_SERVER['REMOTE_ADDR'], 'email' => $email]);
                    } elseif ($userModel->verifyPassword($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['role'] = $user['role_name'];
                        unset($_SESSION['login_attempts']);
                        $userModel->resetFailedAttempts($user['id']);
                        header('Location: index.php');
                        exit;
                    } else {
                        $userModel->incrementFailedAttempts($user['id']);
                        if ($user['failed_attempts'] + 1 >= 5) {
                            $userModel->lockAccount($user['id']);
                            $error = 'Account locked due to too many failed attempts.';
                            $logger->warning('Account locked after failed attempts', ['ip' => $_SERVER['REMOTE_ADDR'], 'email' => $email]);
                        } else {
                            $error = 'Invalid credentials';
                            $logger->warning('Failed login attempt', ['ip' => $_SERVER['REMOTE_ADDR'], 'email' => $email]);
                        }
                    }
                } else {
                    $error = 'Invalid credentials';
                    $logger->warning('Failed login attempt - user not found', ['ip' => $_SERVER['REMOTE_ADDR'], 'email' => $email]);
                }
            }
        }
        include __DIR__ . '/../templates/login.php';
        break;
    case 'register':
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            // Check password strength
            $strength = $userModel->checkPasswordStrength($password);
            if ($strength['score'] < 3) {
                $error = 'Password is too weak. ' . implode(' ', $strength['feedback']);
            } elseif ($userModel->findByEmail($email)) {
                $error = 'Email already exists';
            } else {
                if ($userModel->create($username, $email, $password)) {
                    header('Location: index.php?page=login');
                    exit;
                } else {
                    $error = 'Registration failed';
                }
            }
        }
        include __DIR__ . '/../templates/register.php';
        break;
    case 'logout':
        session_destroy();
        header('Location: index.php');
        exit;
    case 'book_property':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $property_id = (int)$_GET['id'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $booking_date = $_POST['booking_date'];
            $message = $_POST['message'] ?? '';
            $bookingId = $bookingModel->create($_SESSION['user_id'], $property_id, $booking_date, $message);
            header('Location: index.php?page=my_bookings');
            exit;
        }
        $property = $propertyModel->findById($property_id);
        include __DIR__ . '/../templates/book_property.php';
        break;
    case 'admin':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'access_admin_panel')) {
            $logger->warning('Unauthorized access attempt to admin panel', ['user_id' => $_SESSION['user_id'] ?? 'guest', 'ip' => $_SERVER['REMOTE_ADDR']]);
            header('Location: index.php');
            exit;
        }
        $properties = $propertyModel->getAll(100);
        $users = $userModel->getAll();
        $bookings = $bookingModel->getAll();
        $invoiceModel->markOverdue();
        $invoices = $invoiceModel->getAll();
        $roles = $roleModel->getAll();
        $permissions = $permissionModel->getAll();
        $messages = $messageModel->getAll(); // For admin, get all messages
        // Prepare chart data
        $locationCounts = [];
        foreach ($properties as $prop) {
            $loc = $prop['location'];
            $locationCounts[$loc] = ($locationCounts[$loc] ?? 0) + 1;
        }
        $userGrowth = []; // Dummy for now, assume monthly
        for ($i = 1; $i <= 12; $i++) {
            $userGrowth[] = rand(5, 20); // Dummy
        }
        $bookingTrends = [];
        for ($i = 1; $i <= 12; $i++) {
            $bookingTrends[] = rand(1, 10);
        }
        include __DIR__ . '/../templates/admin/admin.php';
        break;
    case 'edit_property':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_properties')) {
            header('Location: index.php');
            exit;
        }
        $id = (int)$_GET['id'];
        $property = $propertyModel->findById($id);
        if (!$property) {
            header('Location: index.php?page=admin');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'price' => (float)$_POST['price'],
                'location' => $_POST['location'],
                'bedrooms' => (int)$_POST['bedrooms'],
                'bathrooms' => (int)$_POST['bathrooms'],
                'property_type' => $_POST['property_type'] ?: null,
                'latitude' => $_POST['latitude'] ?: null,
                'longitude' => $_POST['longitude'] ?: null
            ];
            $current_images = json_decode($property['image_paths'] ?? '[]', true) ?: [];
            if (isset($_FILES['images'])) {
                $upload_dir = __DIR__ . '/uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                    if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                        $image_name = uniqid() . '_' . basename($_FILES['images']['name'][$key]);
                        $file_path = $upload_dir . $image_name;
                        if (move_uploaded_file($tmp_name, $file_path)) {
                            $current_images[] = 'uploads/' . $image_name;
                        }
                    }
                }
            }
            $data['image_paths'] = json_encode($current_images);
            $propertyModel->update($id, $data);
            header('Location: index.php?page=admin');
            exit;
        }
        include __DIR__ . '/../templates/admin/edit_property.php';
        break;
    case 'delete_user':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_users')) {
            $logger->warning('Unauthorized attempt to delete user', ['user_id' => $_SESSION['user_id'] ?? 'guest', 'target_id' => $_GET['id'] ?? 'unknown', 'ip' => $_SERVER['REMOTE_ADDR']]);
            header('Location: index.php');
            exit;
        }
        $id = (int)$_GET['id'];
        $userModel->delete($id);
        $logger->info('User deleted', ['admin_id' => $_SESSION['user_id'], 'deleted_user_id' => $id, 'ip' => $_SERVER['REMOTE_ADDR']]);
        header('Location: index.php?page=admin');
        exit;
    case 'update_user_role':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_users')) {
            $logger->warning('Unauthorized attempt to update user role', ['user_id' => $_SESSION['user_id'] ?? 'guest', 'target_id' => $_POST['user_id'] ?? 'unknown', 'ip' => $_SERVER['REMOTE_ADDR']]);
            header('Location: index.php');
            exit;
        }
        $id = (int)$_POST['user_id'];
        $roleId = (int)$_POST['role_id'];
        $userModel->updateRole($id, $roleId);
        $logger->info('User role updated', ['admin_id' => $_SESSION['user_id'], 'updated_user_id' => $id, 'new_role_id' => $roleId, 'ip' => $_SERVER['REMOTE_ADDR']]);
        header('Location: index.php?page=admin');
        exit;
    case 'add_user':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_users')) {
            header('Location: index.php');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $roleId = (int)$_POST['role_id'] ?? null;
            if ($userModel->create($username, $email, $password, $roleId)) {
                header('Location: index.php?page=admin');
                exit;
            } else {
                $error = 'Failed to add user';
            }
        }
        include __DIR__ . '/../templates/admin/add_user.php';
        break;
    case 'update_booking_status':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_bookings')) {
            header('Location: index.php');
            exit;
        }
        $id = (int)$_POST['booking_id'];
        $status = $_POST['status'];
        $bookingModel->updateStatus($id, $status);
        // Generate invoice if confirmed and not exists
        if ($status === 'confirmed' && !$invoiceModel->existsForBooking($id)) {
            $booking = $bookingModel->findById($id); // Need to add findById to Booking
            if ($booking) {
                $property = $propertyModel->findById($booking['property_id']);
                $amount = $property['price'];
                $dueDate = date('Y-m-d', strtotime('+30 days'));
                $invoiceModel->create($id, $booking['user_id'], $amount, $dueDate, 'Booking invoice for ' . $property['title']);
            }
        }
        header('Location: index.php?page=admin');
        exit;
    case 'update_invoice_status':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_bookings')) { // Assuming manage_bookings includes invoices
            header('Location: index.php');
            exit;
        }
        $id = (int)$_POST['invoice_id'];
        $status = $_POST['status'];
        $invoiceModel->updateStatus($id, $status);
        header('Location: index.php?page=admin');
        exit;
    case 'add_invoice':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_bookings')) {
            header('Location: index.php');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = (int)$_POST['user_id'];
            $amount = (float)$_POST['amount'];
            $dueDate = $_POST['due_date'] ?: null;
            $notes = $_POST['notes'] ?: null;
            if ($invoiceModel->create(null, $userId, $amount, $dueDate, $notes)) {
                header('Location: index.php?page=admin#invoices');
                exit;
            } else {
                $error = 'Failed to add invoice';
            }
        }
        header('Location: index.php?page=admin#invoices');
        exit;
    case 'delete_booking':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_bookings')) {
            header('Location: index.php');
            exit;
        }
        $id = (int)$_GET['id'];
        $bookingModel->delete($id);
        break;
    case 'add_property':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_properties')) {
            header('Location: index.php');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'price' => (float)$_POST['price'],
                'location' => $_POST['location'],
                'bedrooms' => (int)$_POST['bedrooms'],
                'bathrooms' => (int)$_POST['bathrooms'],
                'property_type' => $_POST['property_type'] ?: null
            ];
            $image_paths = [];
            if (isset($_FILES['images'])) {
                $upload_dir = __DIR__ . '/uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                    if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                        $image_name = uniqid() . '_' . basename($_FILES['images']['name'][$key]);
                        $file_path = $upload_dir . $image_name;
                        if (move_uploaded_file($tmp_name, $file_path)) {
                            $image_paths[] = 'uploads/' . $image_name;
                        }
                    }
                }
            }
            $coords = $propertyModel->geocode($data['location']);
            $latitude = $coords ? $coords['latitude'] : null;
            $longitude = $coords ? $coords['longitude'] : null;
            // Override with POST if set (from map)
            if (!empty($_POST['latitude'])) $latitude = (float)$_POST['latitude'];
            if (!empty($_POST['longitude'])) $longitude = (float)$_POST['longitude'];
            if ($propertyModel->create($data['title'], $data['description'], $data['price'], $data['location'], $data['bedrooms'], $data['bathrooms'], null, $_SESSION['user_id'], $data['property_type'], $image_paths, $latitude, $longitude)) {
                header('Location: index.php?page=admin');
                exit;
            } else {
                $error = 'Failed to add property';
            }
        }
        include __DIR__ . '/../templates/admin/add_property.php';
        break;
    case 'toggle_favorite':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $propertyId = (int)($_GET['id'] ?? 0);
        if ($userModel->isFavorite($_SESSION['user_id'], $propertyId)) {
            $userModel->removeFavorite($_SESSION['user_id'], $propertyId);
        } else {
            $userModel->addFavorite($_SESSION['user_id'], $propertyId);
        }
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header('Location: ' . $referer);
        exit;
    case 'update_booking_status':
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php');
            exit;
        }
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';
        $bookingModel->updateStatus($bookingId, $status);
        header('Location: index.php?page=admin#bookings');
        exit;
    case 'messages':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $messages = $messageModel->getInbox($_SESSION['user_id']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
            // Send to admin
            $admins = $userModel->getAll();
            $admin = array_filter($admins, fn($u) => $u['role'] === 'admin');
            if (!empty($admin)) {
                $adminId = reset($admin)['id'];
                $messageModel->send($_SESSION['user_id'], $adminId, $_POST['message']);
                $success = 'Message sent!';
            } else {
                $error = 'No admin found.';
            }
        }
        include __DIR__ . '/../templates/messages.php';
        break;
    case 'mark_read':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $id = (int)$_GET['id'];
        $messageModel->markAsRead($id, $_SESSION['user_id']);
        header('Location: index.php?page=messages');
        exit;
    case 'my_invoices':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $invoices = $invoiceModel->getByUser($_SESSION['user_id']);
        include __DIR__ . '/../templates/my_invoices.php';
        break;
    case 'create_checkout_session':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $invoiceId = (int)$_GET['invoice_id'];
        $invoice = $invoiceModel->findById($invoiceId);
        if (!$invoice || $invoice['user_id'] != $_SESSION['user_id']) {
            echo json_encode(['error' => 'Invalid invoice']);
            exit;
        }
        require_once 'vendor/autoload.php';
        \Stripe\Stripe::setApiKey(getenv('STRIPE_SECRET_KEY'));
        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Invoice Payment - ' . $invoice['notes'],
                    ],
                    'unit_amount' => $invoice['amount'] * 100, // cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => 'http://localhost:8000/index.php?page=payment_success&invoice_id=' . $invoiceId,
            'cancel_url' => 'http://localhost:8000/index.php?page=my_invoices',            'metadata' => [
                'invoice_id' => $invoice['id'],
            ],        ]);
        echo json_encode(['id' => $session->id]);
        exit;
    case 'payment_success':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $invoiceId = (int)$_GET['invoice_id'];
        $invoice = $invoiceModel->findById($invoiceId);
        if ($invoice && $invoice['user_id'] == $_SESSION['user_id']) {
            $invoiceModel->updateStatus($invoiceId, 'paid');
            $logger->info('Invoice paid', ['user_id' => $_SESSION['user_id'], 'invoice_id' => $invoiceId]);
        }
        header('Location: index.php?page=my_invoices&success=1');
        exit;
    case 'stripe_webhook':
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];
        $endpoint_secret = getenv('STRIPE_WEBHOOK_SECRET');

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
        } catch(\UnexpectedValueException $e) {
            http_response_code(400);
            exit();
        } catch(\Stripe\Exception\SignatureVerificationException $e) {
            http_response_code(400);
            exit();
        }

        if ($event->type == 'checkout.session.completed') {
            $session = $event->data->object;
            $invoiceId = $session->metadata->invoice_id;
            $invoice = $invoiceModel->findById($invoiceId);
            if ($invoice && $invoice['status'] !== 'paid') {
                $invoiceModel->updateStatus($invoiceId, 'paid');
                $logger->info('Invoice paid via webhook', ['invoice_id' => $invoiceId, 'stripe_session_id' => $session->id]);
            }
        }

        http_response_code(200);
        exit;
    case 'tenants':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $tenants = $tenantModel->getAllByUser($_SESSION['user_id']);
        include __DIR__ . '/../templates/tenants.php';
        break;
    case 'add_tenant':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $property_id = (int)$_POST['property_id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $lease_start = $_POST['lease_start'];
            $lease_end = $_POST['lease_end'];
            $rent_amount = (float)$_POST['rent_amount'];
            if ($tenantModel->create($property_id, $name, $email, $phone, $lease_start, $lease_end, $rent_amount, $_SESSION['user_id'])) {
                header('Location: index.php?page=tenants&success=1');
                exit;
            } else {
                $error = 'Failed to add tenant.';
            }
        }
        $properties = $propertyModel->getAllByUser($_SESSION['user_id']);
        include __DIR__ . '/../templates/add_tenant.php';
        break;
    case 'maintenance':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $requests = isset($_SESSION['role']) && $_SESSION['role'] === 'admin' ? $maintenanceModel->getAll() : $maintenanceModel->getByUser($_SESSION['user_id']);
        $vendors = isset($_SESSION['role']) && $_SESSION['role'] === 'admin' ? $vendorModel->getAll() : [];
        include __DIR__ . '/../templates/maintenance.php';
        break;
    case 'add_maintenance':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $property_id = (int)$_POST['property_id'];
            $description = $_POST['description'];
            $priority = $_POST['priority'] ?? 'medium';
            if ($maintenanceModel->create($property_id, $_SESSION['user_id'], $description, $priority)) {
                header('Location: index.php?page=maintenance&success=1');
                exit;
            } else {
                $error = 'Failed to submit maintenance request.';
            }
        }
        $properties = $propertyModel->getAllByUser($_SESSION['user_id']);
        include __DIR__ . '/../templates/add_maintenance.php';
        break;
    case 'update_maintenance_status':
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php?page=login');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['id'];
            $status = $_POST['status'];
            if ($maintenanceModel->updateStatus($id, $status)) {
                header('Location: index.php?page=maintenance&updated=1');
                exit;
            } else {
                $error = 'Failed to update status.';
            }
        }
        break;
    case 'owner_dashboard':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $properties = $propertyModel->getAllByUser($_SESSION['user_id']);
        $tenants = $tenantModel->getAllByUser($_SESSION['user_id']);
        $maintenance = $maintenanceModel->getByUser($_SESSION['user_id']);
        $invoices = $invoiceModel->getByUser($_SESSION['user_id']);
        include __DIR__ . '/../templates/owner_dashboard.php';
        break;
    case 'generate_rent_invoices':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tenants = $tenantModel->getAllByUser($_SESSION['user_id']);
            $generated = 0;
            foreach ($tenants as $tenant) {
                $due_date = date('Y-m-d', strtotime('+1 month'));
                if ($invoiceModel->createRentInvoice($tenant['id'], $tenant['rent_amount'], $due_date)) {
                    $generated++;
                }
            }
            header('Location: index.php?page=owner_dashboard&generated=' . $generated);
            exit;
        }
        break;
    case 'leads':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $leads = isset($_SESSION['role']) && $_SESSION['role'] === 'admin' ? $leadModel->getAll() : $leadModel->getByPropertyOwner($_SESSION['user_id']);
        include __DIR__ . '/../templates/leads.php';
        break;
    case 'submit_lead':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $property_id = (int)$_POST['property_id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $message = $_POST['message'];
            if ($leadModel->create($property_id, $name, $email, $phone, $message)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
            exit;
        }
        break;
    case 'documents':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        $documents = $documentModel->getByUser($_SESSION['user_id']);
        include __DIR__ . '/../templates/documents.php';
        break;
    case 'upload_document':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
            $title = $_POST['title'];
            $type = $_POST['type'];
            $tenant_id = !empty($_POST['tenant_id']) ? (int)$_POST['tenant_id'] : null;
            $property_id = !empty($_POST['property_id']) ? (int)$_POST['property_id'] : null;
            $file = $_FILES['document'];
            if ($file['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../uploads/documents/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $fileName = uniqid() . '_' . basename($file['name']);
                $filePath = $uploadDir . $fileName;
                if (move_uploaded_file($file['tmp_name'], $filePath)) {
                    $documentModel->create($_SESSION['user_id'], $title, 'uploads/documents/' . $fileName, $type, $tenant_id, $property_id);
                    header('Location: index.php?page=documents&success=1');
                    exit;
                }
            }
            $error = 'Failed to upload document.';
        }
        $tenants = $tenantModel->getAllByUser($_SESSION['user_id']);
        $properties = $propertyModel->getAllByUser($_SESSION['user_id']);
        include __DIR__ . '/../templates/upload_document.php';
        break;
    case 'delete_document':
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }
        $id = (int)$_POST['id'];
        $documentModel->delete($id);
        header('Location: index.php?page=documents&deleted=1');
        exit;
    case 'reports':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }
        // For simplicity, owner reports
        $totalProperties = count($propertyModel->getAllByUser($_SESSION['user_id']));
        $totalTenants = count($tenantModel->getAllByUser($_SESSION['user_id']));
        $totalMaintenance = count($maintenanceModel->getByUser($_SESSION['user_id']));
        $totalInvoices = count($invoiceModel->getByUser($_SESSION['user_id']));
        $paidInvoices = count(array_filter($invoiceModel->getByUser($_SESSION['user_id']), fn($i) => $i['status'] == 'paid'));
        $totalRevenue = array_sum(array_map(fn($i) => $i['status'] == 'paid' ? $i['amount'] : 0, $invoiceModel->getByUser($_SESSION['user_id'])));
        include __DIR__ . '/../templates/reports.php';
        break;
    case 'vendors':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_vendors')) {
            header('Location: index.php?page=login');
            exit;
        }
        $vendors = $vendorModel->getAll();
        include __DIR__ . '/../templates/vendors.php';
        break;
    case 'add_vendor':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_vendors')) {
            header('Location: index.php?page=login');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $specialty = $_POST['specialty'];
            if ($vendorModel->create($name, $email, $phone, $specialty)) {
                header('Location: index.php?page=vendors&success=1');
                exit;
            } else {
                $error = 'Failed to add vendor.';
            }
        }
        include __DIR__ . '/../templates/add_vendor.php';
        break;
    case 'assign_vendor':
        if (!isset($_SESSION['user_id']) || !$userModel->hasPermission($_SESSION['user_id'], 'manage_bookings')) {
            header('Location: index.php?page=login');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $maintenance_id = (int)$_POST['maintenance_id'];
            $vendor_id = !empty($_POST['vendor_id']) ? (int)$_POST['vendor_id'] : null;
            if ($maintenanceModel->assignVendor($maintenance_id, $vendor_id)) {
                header('Location: index.php?page=maintenance&assigned=1');
                exit;
            } else {
                $error = 'Failed to assign vendor.';
            }
        }
        break;
    default:
        include __DIR__ . '/../templates/404.php';
}

// API Endpoints
if (isset($_GET['api'])) {
    header('Content-Type: application/json');
    $api = $_GET['api'];
    switch ($api) {
        case 'properties':
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $properties = $propertyModel->getAll(50, 0);
                echo json_encode($properties);
            }
            break;
        case 'property':
            if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
                $property = $propertyModel->findById((int)$_GET['id']);
                echo json_encode($property);
            }
            break;
        case 'bookings':
            if (!isset($_SESSION['user_id'])) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized']);
                exit;
            }
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $bookings = $bookingModel->getByUser($_SESSION['user_id']);
                echo json_encode($bookings);
            } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = json_decode(file_get_contents('php://input'), true);
                $property_id = (int)$data['property_id'];
                $check_in = $data['check_in'];
                $check_out = $data['check_out'];
                $guests = (int)$data['guests'];
                if ($bookingModel->create($property_id, $_SESSION['user_id'], $check_in, $check_out, $guests)) {
                    echo json_encode(['success' => true]);
                } else {
                    http_response_code(400);
                    echo json_encode(['error' => 'Failed to create booking']);
                }
            }
            break;
        default:
            http_response_code(404);
            echo json_encode(['error' => 'API endpoint not found']);
    }
    exit;
}