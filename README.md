# Real Estate Platform

A comprehensive real estate platform built with PHP 8.4, MySQL, Bootstrap 5, Chart.js, Leaflet.js, and hCaptcha.

## Features

### Core Functionality
- **Property Listings**: Browse, search, and filter properties with advanced criteria (price, location, bedrooms, bathrooms, property type).
- **User Management**: Registration, login, profile management, favorites, and role-based access control (RBAC) with dynamic roles and permissions.
- **Bookings**: Users can book properties and send inquiries; admins can manage booking statuses.
- **Reviews & Ratings**: Users can leave reviews on properties.
- **Messaging System**: In-app messaging between users and admins.
- **Maps Integration**: Interactive maps using Leaflet.js for property locations.
- **Admin Dashboard**: Comprehensive admin panel with analytics (charts for user growth, bookings, popular locations), property management, user management, and settings.

### Security & Performance
- **Security Features**: hCaptcha for forms, rate limiting, input sanitization, and CSRF protection.
- **SEO Optimization**: Meta tags, sitemaps, and structured data for better search engine visibility.
- **Responsive Design**: Mobile-friendly interface with Bootstrap 5 and dark mode toggle.
- **Performance**: Optimized queries, caching, and efficient database design.

### Advanced Admin Features
- **Role-Based Access Control (RBAC)**: Create custom roles and assign permissions dynamically.
- **Permission Management**: Granular permissions for managing properties, users, bookings, messages, reviews, and settings.
- **Analytics Dashboard**: Visual charts for user growth, booking trends, and location popularity.
- **CRUD Operations**: Full create, read, update, delete for properties, users, bookings, and messages.
- **Manual Invoice Creation**: Admins can create custom invoices for users.
- **Modular Admin Panel**: Refactored into maintainable components with permission-based visibility.

## Requirements

- PHP 8.4 or higher
- MySQL 5.7 or higher
- Composer
- Web server (Apache/Nginx) with mod_rewrite enabled

## Requirements

- PHP 8.4 or higher
- MySQL 5.7 or higher
- Composer
- Web server (Apache/Nginx) with mod_rewrite enabled

## Setup Instructions

1. **Clone or Download**: Place the project in your web server's root directory.

2. **Install Dependencies**:
   ```
   composer install
   ```

3. **Database Setup**:
   - Create a MySQL database (default name: `realestat`).
   - Run the SQL script in `config/schema.sql` to create tables, insert default data, and set up the admin user.

4. **Environment Configuration**:
   - Update `.env` with your database credentials and other settings.
   - Configure hCaptcha keys in `.env` for CAPTCHA functionality.
   - Default admin login: email `admin@example.com`, password `admin`.

5. **Web Server Configuration**:
   - Ensure the document root points to the `public` directory.
   - Enable URL rewriting for clean URLs.

6. **Access the Application**:
   - Visit `http://your-domain/index.php` (or `http://localhost:8000` if using PHP's built-in server).

## Usage

### For Users
- **Browse & Search**: Explore properties on the homepage, use filters on the search page.
- **Account Management**: Register, login, manage profile, add favorites.
- **Interactions**: Book properties, leave reviews, send messages.
- **Dark Mode**: Toggle between light and dark themes.

### For Admins
- **Dashboard**: View analytics and manage the platform.
- **Property Management**: Add, edit, delete properties with image uploads.
- **User Management**: Manage users, assign roles and permissions.
- **Bookings & Messages**: Handle inquiries and update statuses.
- **Settings**: Configure platform settings (future feature).

## API & Integrations

- **hCaptcha**: Integrated for form protection (migrated from Google reCAPTCHA).
- **Leaflet.js**: For map visualizations.
- **Chart.js**: For admin dashboard charts.
- **Bootstrap 5**: For responsive UI components.

## Development

- **Project Structure**:
  - `public/`: Web-accessible files (index.php, assets).
  - `src/`: PHP classes (Models, Config).
  - `templates/`: HTML templates, including modular admin components.
  - `config/`: Database schema and configuration.

- **Running Locally**:
  ```
  php -S localhost:8000 -t public
  ```

- **Database Migrations**: Update `config/schema.sql` for schema changes.

## Contributing

1. Fork the repository.
2. Create a feature branch.
3. Make changes and test thoroughly.
4. Submit a pull request.

## License

## Changelog

### Version 1.1.0 (December 19, 2025)
- **Admin Panel Refactoring**: Modularized admin interface into separate components for better maintainability
- **Security Updates**: Migrated to hCaptcha, added manual invoice creation
- **UI Improvements**: Responsive charts, permission-based sidebar visibility
- **Technical**: PHP 8.4 upgrade, enhanced models and error handling

This project is open-source. See LICENSE file for details.

## Notes

- Uploaded images are stored in `public/uploads/`.
- Ensure proper file permissions for uploads and logs.
- For production, use HTTPS and secure your `.env` file.
- Ensure the `public/uploads/` directory is writable.
- For production, configure proper session handling and security measures.