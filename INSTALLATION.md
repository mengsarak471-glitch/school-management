# Student Attendance Management System - Installation Guide

## System Requirements

- PHP 8.1 or higher
- Composer
- MySQL 5.7 or higher
- Node.js & NPM (for asset compilation)
- Laravel 11

## Installation Steps

### 1. Clone or Setup Project

If you're starting fresh, ensure all files are in your Laravel project directory.

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Configuration

Edit `.env` file and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=attendance_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Create Database

Create a new MySQL database:

```sql
CREATE DATABASE attendance_system;
```

### 6. Run Migrations

```bash
php artisan migrate
```

This will create the following tables:
- users
- students
- attendances
- password_reset_tokens
- sessions

### 7. Seed Database (Optional)

```bash
php artisan db:seed
```

This will create:
- Admin user (email: admin@example.com, password: password)
- 50 sample students

### 8. Storage Link

Create symbolic link for file storage:

```bash
php artisan storage:link
```

### 9. Install Additional Packages

For PDF export functionality:

```bash
composer require barryvdh/laravel-dompdf
```

For Excel export functionality (optional):

```bash
composer require maatwebsite/excel
```

### 10. Compile Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 11. Start Development Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## Default Login Credentials

- **Email:** admin@example.com
- **Password:** password

## File Permissions

Ensure the following directories are writable:

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

## Additional Configuration

### PDF Export Setup

Add to `config/app.php` providers array:

```php
Barryvdh\DomPDF\ServiceProvider::class,
```

Add to aliases array:

```php
'PDF' => Barryvdh\DomPDF\Facade\Pdf::class,
```

### Excel Export Setup (Optional)

Publish configuration:

```bash
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider"
```

## Troubleshooting

### Issue: Storage link not working
**Solution:** Run `php artisan storage:link` again

### Issue: Permission denied errors
**Solution:** 
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Issue: Class not found errors
**Solution:** 
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Issue: Database connection error
**Solution:** Verify database credentials in `.env` file and ensure MySQL is running

## Production Deployment

For production deployment:

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Set proper file permissions
7. Configure web server (Apache/Nginx)

## Features Included

✅ Dashboard with statistics
✅ Student Management (CRUD)
✅ Daily Attendance Marking
✅ Attendance History
✅ Daily Reports
✅ Weekly Reports
✅ Monthly Reports
✅ PDF Export
✅ Print Functionality
✅ Photo Upload
✅ Search & Filter
✅ Responsive Design
✅ Bootstrap 5 UI
✅ SweetAlert Notifications
✅ Laravel Authentication

## Support

For issues or questions, please check:
- Laravel Documentation: https://laravel.com/docs
- Bootstrap Documentation: https://getbootstrap.com/docs

## License

This project is open-source and available under the MIT License.
