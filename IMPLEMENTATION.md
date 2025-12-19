# Real Estate Platform - Technical Implementation Document

## Overview

This document provides a comprehensive technical overview of the Real Estate Platform, a full-featured ERP system built with PHP 8.4, MySQL, and modern web technologies. The platform offers property management, tenant operations, financial tracking, and administrative controls comparable to commercial solutions like Buildium.

**Version**: 1.1.0  
**Date**: December 19, 2025  
**Technologies**: PHP 8.4, MySQL 8.0, Bootstrap 5, JavaScript, Composer

## Architecture

### Tech Stack
- **Backend**: PHP 8.4 with PDO for database interactions
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript (ES6+)
- **Database**: MySQL 8.0 with InnoDB engine
- **Libraries**:
  - Stripe PHP SDK (payments)
  - Monolog (logging)
  - zxcvbn (password strength)
  - hCaptcha (bot protection, switched from Google reCAPTCHA)
  - Leaflet.js (maps)
  - Chart.js (analytics)
- **Server**: Apache/Nginx with PHP-FPM (production)

### Application Structure
```
realestat/
├── public/                 # Web root
│   ├── index.php          # Main entry point
│   ├── uploads/           # File uploads (images, documents)
│   └── assets/            # Static files (CSS, JS, images)
├── src/                   # Source code
│   ├── Models/            # Data models (User, Property, etc.)
│   └── Controllers/       # Business logic (if separated)
├── templates/             # Twig/HTML templates
├── database/              # SQL migrations and schemas
├── vendor/                # Composer dependencies
├── logs/                  # Application logs
├── .env                   # Environment configuration
└── composer.json          # Dependency management
```

### Design Patterns
- **MVC-like**: Models handle data, templates for views, index.php as controller
- **Repository Pattern**: Models encapsulate database operations
- **Dependency Injection**: PDO and logger injected into models
- **Observer Pattern**: Event-driven logging and notifications

## Installation & Setup

### Prerequisites
- PHP 8.4+ with extensions: pdo_mysql, curl, gd, mbstring, xml, zip
- MySQL 8.0+
- Composer 2.x
- Node.js (optional, for frontend tooling)
- Web server (Apache/Nginx) for production

### Local Development Setup

1. **Clone Repository**:
   ```bash
   git clone <repository-url>
   cd realestat
   ```

2. **Install Dependencies**:
   ```bash
   composer install
   ```

3. **Database Setup**:
   ```bash
   mysql -u root -p
   CREATE DATABASE realestat;
   CREATE USER 'realestat'@'localhost' IDENTIFIED BY 'realestat';
   GRANT ALL PRIVILEGES ON realestat.* TO 'realestat'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```

4. **Run Migrations**:
   ```bash
   # Run all migration scripts in database/ directory
   php database/migrate_users.php
   php database/migrate_properties.php
   # ... run all .php migration files
   ```

5. **Environment Configuration**:
   ```bash
   cp .env.example .env
   # Edit .env with your settings
   ```

6. **Start Development Server**:
   ```bash
   php -S localhost:8000 -t public
   ```
   Access at: http://localhost:8000

### Production Deployment
See the production deployment checklist in the main README for detailed steps.

## Recent Updates & Refactoring

### Version 1.1.0 Changes (December 19, 2025)

#### Admin Panel Refactoring
- **Modular Architecture**: Split the monolithic `admin.php` template into smaller, maintainable components:
  - `admin_dashboard.php`: Statistics cards and analytics charts
  - `admin_users.php`: User management table
  - `admin_properties.php`: Property management interface
  - `admin_bookings.php`: Booking management
  - `admin_invoices.php`: Invoice management with manual invoice creation
  - `admin_messages.php`: Admin messaging system
  - `admin_user_management.php`: Roles and permissions management
- **Permission-Based Visibility**: All admin sections and sidebar links are now conditionally displayed based on user permissions
- **Improved Maintainability**: Easier to update individual sections without affecting others

#### Security Enhancements
- **CAPTCHA Migration**: Switched from Google reCAPTCHA to hCaptcha for better privacy and performance
- **Manual Invoice Creation**: Added ability for admins to create manual invoices for users
- **Enhanced Permission Checks**: More granular permission validation throughout the application

#### UI/UX Improvements
- **Responsive Charts**: Optimized chart sizes for better dashboard layout
- **Conditional Sidebar**: Admin sidebar now only shows accessible sections based on permissions
- **Better Error Handling**: Improved error messages and validation feedback

#### Technical Improvements
- **PHP 8.4 Upgrade**: Updated from PHP 8.1 to 8.4 for latest features and security
- **Model Enhancements**: Added `getAll()` method to Message model for admin overview
- **Database Optimization**: Improved queries for better performance

## Database Schema

### Core Tables

#### users
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100),
    avatar_path VARCHAR(255),
    role_name VARCHAR(50) DEFAULT 'user',
    failed_attempts INT DEFAULT 0,
    locked_until DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### properties
```sql
CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    location VARCHAR(255),
    bedrooms INT,
    bathrooms INT,
    image_path VARCHAR(255),
    image_paths JSON,
    image_hashes JSON,
    user_id INT NOT NULL,
    property_type VARCHAR(50),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### bookings
```sql
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    property_id INT NOT NULL,
    booking_date DATE NOT NULL,
    message TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);
```

#### invoices
```sql
CREATE TABLE invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NULL,
    tenant_id INT NULL,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE,
    notes TEXT,
    status ENUM('pending', 'paid', 'overdue') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### tenants
```sql
CREATE TABLE tenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    lease_start DATE NOT NULL,
    lease_end DATE NOT NULL,
    rent_amount DECIMAL(10,2) NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### maintenance_requests
```sql
CREATE TABLE maintenance_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    user_id INT NOT NULL,
    description TEXT NOT NULL,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    assigned_vendor INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_vendor) REFERENCES vendors(id) ON DELETE SET NULL
);
```

#### vendors
```sql
CREATE TABLE vendors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    specialty VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### leads
```sql
CREATE TABLE leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);
```

#### documents
```sql
CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    type ENUM('lease', 'background_check', 'insurance', 'other') DEFAULT 'other',
    tenant_id INT NULL,
    property_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE SET NULL,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE SET NULL
);
```

### Relationships
- Users own properties, tenants, documents
- Properties have bookings, reviews, maintenance requests, leads
- Tenants linked to properties and users (owners)
- Invoices linked to bookings or tenants
- Maintenance requests assigned to vendors

## API Documentation

### Authentication
All API endpoints requiring authentication use session-based auth. Include session cookies in requests.

### Endpoints

#### GET /index.php?api=properties
**Description**: Retrieve list of properties  
**Response**: JSON array of property objects  
**Example**:
```json
[
  {
    "id": 1,
    "title": "Modern Apartment",
    "price": 1500.00,
    "location": "Downtown",
    "bedrooms": 2,
    "bathrooms": 1
  }
]
```

#### GET /index.php?api=property&id={id}
**Description**: Get detailed property information  
**Parameters**: id (integer)  
**Response**: JSON property object with full details

#### GET /index.php?api=bookings
**Description**: Get user's bookings (authenticated)  
**Response**: JSON array of booking objects

#### POST /index.php?api=bookings
**Description**: Create a new booking (authenticated)  
**Body**: JSON
```json
{
  "property_id": 1,
  "check_in": "2025-12-20",
  "check_out": "2025-12-25",
  "guests": 2
}
```
**Response**: `{"success": true}` or error object

## Features Implementation

### User Management
- **Registration**: Password strength validation using zxcvbn
- **Authentication**: Session-based with account lockout after 5 failed attempts
- **Profiles**: Avatar upload with file validation
- **RBAC**: Dynamic roles and permissions system

### Property Management
- **CRUD Operations**: Create, read, update, delete properties
- **Image Handling**: Multiple image uploads with hash verification for integrity
- **Search & Filters**: Advanced filtering by price, location, type
- **Favorites**: User-specific property bookmarks

### Financial System
- **Stripe Integration**: Secure payment processing with webhooks
- **Invoice Management**: Automatic generation for bookings and rent
- **Payment Tracking**: Status updates and revenue analytics

### ERP Features
- **Tenant Management**: Lease tracking, rent collection
- **Maintenance System**: Request submission, vendor assignment, status tracking
- **Lead Management**: Contact capture, prospect tracking
- **Document Management**: Secure file uploads with categorization
- **Reporting**: Dashboard analytics with Chart.js visualizations

### Security Features
- **Input Validation**: Sanitization and prepared statements
- **CSRF Protection**: Tokens for forms (where implemented)
- **XSS Prevention**: Output escaping in templates
- **Logging**: Monolog for security events and audit trails
- **SSL Enforcement**: HTTPS redirects in production
- **File Security**: Upload restrictions, path traversal protection

## Security Implementation

### Authentication & Authorization
- Password hashing with bcrypt
- Session management with secure cookies
- Role-based access control with granular permissions
- Account lockout mechanism

### Data Protection
- PDO prepared statements prevent SQL injection
- File upload validation prevents malicious uploads
- Sensitive data encryption (emails, etc.)
- CSRF tokens on critical forms

### Monitoring & Logging
- Security event logging (failed logins, permission violations)
- Error logging with Monolog
- Audit trails for admin actions

### Compliance
- OWASP Top 10 adherence
- GDPR considerations for data handling
- Secure configuration practices

## Performance Optimization

### Database
- Indexed columns for common queries
- Connection pooling via PDO
- Query optimization with EXPLAIN

### Frontend
- Bootstrap 5 for responsive design
- Lazy loading for images
- Minified CSS/JS in production

### Caching
- Composer autoloader optimization
- Static asset caching headers
- Database query result caching (future enhancement)

## Testing & Quality Assurance

### Unit Testing
- PHPUnit for model testing
- Mock objects for external dependencies

### Integration Testing
- End-to-end booking and payment flows
- API endpoint testing with Postman

### Security Testing
- OWASP ZAP for vulnerability scanning
- Dependency checking with `composer audit`

## Deployment & Maintenance

### Production Checklist
- Server provisioning (2GB RAM minimum)
- SSL certificate installation
- Database migration and backup
- File permissions configuration
- Environment variable setup

### Monitoring
- Log file monitoring
- Performance metrics (response times, error rates)
- Database health checks

### Backup Strategy
- Daily database dumps
- File system backups
- Offsite storage

## Development Guidelines

### Code Style
- PSR-12 PHP standards
- Consistent naming conventions
- Inline documentation

### Version Control
- Git with feature branches
- Semantic versioning
- Pull request reviews

### Contributing
1. Fork the repository
2. Create a feature branch
3. Make changes with tests
4. Submit pull request

## Troubleshooting

### Common Issues
- **Database Connection**: Check .env credentials and MySQL service
- **File Uploads**: Verify upload directory permissions
- **SSL Errors**: Ensure certificates are properly installed
- **Permissions**: Check RBAC configuration for user roles

### Logs
- Application logs: `logs/security.log`
- PHP errors: Check web server error logs
- Database errors: Enable query logging

## Future Enhancements

- Mobile app development using API
- Multi-tenancy for multiple agencies
- Advanced analytics with machine learning
- Integration with third-party services (QuickBooks, etc.)
- Real-time notifications with WebSockets

## Support

For technical support or questions:
- Email: support@realestat.com
- Documentation: https://docs.realestat.com
- Issues: GitHub repository issues

---

This document is maintained alongside the codebase. Please update it with any architectural changes.</content>
<parameter name="filePath">/home/mt/p8/IMPLEMENTATION.md