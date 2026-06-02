# Student Attendance Management System

A comprehensive web-based Student Attendance Management System built with Laravel 11, PHP 8.1+, MySQL, Bootstrap 5, HTML, CSS, and JavaScript.

## Features

### 📊 Dashboard
- Total Students Count
- Present Today Count
- Absent Today Count
- Attendance Percentage
- Recent Attendance Records
- Quick Action Cards

### 👨‍🎓 Student Management
- Add New Student
- Edit Student Information
- Delete Student
- View Student Profile
- Student Photo Upload
- Search Students by Name/ID
- Pagination Support

**Student Fields:**
- Student ID (Unique)
- Full Name
- Gender (Male/Female/Other)
- Date of Birth
- Phone Number
- Address
- Photo

### ✅ Attendance Management
- Daily Attendance Form
- Mark Present/Absent/Late
- Attendance Date Selection
- Attendance Notes
- Mark All Present (Quick Action)
- View Attendance History
- Filter by Date, Status, Student

### 📈 Reports
- **Daily Report:** View attendance for specific date
- **Weekly Report:** View attendance for a week
- **Monthly Report:** View attendance for a month with percentages
- **Student Attendance History:** Individual student records
- Export to PDF
- Print Reports

### 🔍 Search & Filter
- Search Students by Name or ID
- Filter Attendance by Date
- Filter by Attendance Status
- Filter by Student Name

### 🔒 Security
- Laravel Authentication System
- Login/Logout Functionality
- Admin Role
- CSRF Protection
- Form Validation
- Secure File Upload

### 🎨 UI/UX Design
- Professional Dashboard Layout
- Responsive Design (Mobile-Friendly)
- Bootstrap 5 Framework
- Sidebar Navigation
- Modern Card-Based Layout
- SweetAlert2 Notifications
- Bootstrap Icons
- Gradient Color Schemes
- Hover Effects & Animations

## Technology Stack

- **Backend:** Laravel 11, PHP 8.1+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **CSS Framework:** Bootstrap 5.3
- **Icons:** Bootstrap Icons
- **Notifications:** SweetAlert2
- **PDF Generation:** DomPDF
- **Excel Export:** Maatwebsite Excel (Optional)
- **DataTables:** jQuery DataTables

## Database Schema

### Students Table
```sql
- id (Primary Key)
- student_id (Unique)
- name
- gender (enum: Male, Female, Other)
- dob (Date of Birth)
- phone
- address
- photo (nullable)
- created_at
- updated_at
```

### Attendances Table
```sql
- id (Primary Key)
- student_id (Foreign Key)
- attendance_date
- status (enum: Present, Absent, Late)
- note (nullable)
- created_at
- updated_at
- UNIQUE(student_id, attendance_date)
```

## Installation

See [INSTALLATION.md](INSTALLATION.md) for detailed installation instructions.

### Quick Start

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env file
# Then run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed

# Create storage link
php artisan storage:link

# Install PDF package
composer require barryvdh/laravel-dompdf

# Start server
php artisan serve
```

**Default Login:**
- Email: admin@example.com
- Password: password

## Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── StudentController.php
│   │   ├── AttendanceController.php
│   │   └── ReportController.php
│   ├── Models/
│   │   ├── Student.php
│   │   └── Attendance.php
│   └── Exports/
│       └── AttendanceExport.php
├── database/
│   ├── migrations/
│   │   ├── create_students_table.php
│   │   └── create_attendances_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── StudentSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── dashboard/
│       │   └── index.blade.php
│       ├── students/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       ├── attendance/
│       │   ├── index.blade.php
│       │   └── history.blade.php
│       └── reports/
│           ├── index.blade.php
│           ├── daily.blade.php
│           ├── weekly.blade.php
│           ├── monthly.blade.php
│           └── pdf/
│               ├── daily.blade.php
│               └── monthly.blade.php
└── routes/
    └── web.php
```

## Key Features Explained

### Dashboard Statistics
Real-time statistics showing:
- Total number of students
- Students present today
- Students absent today
- Overall attendance percentage
- Recent attendance records (last 10)

### Attendance Marking
- Select date to mark attendance
- View all students in a table
- Quick dropdown to mark Present/Absent/Late
- Add optional notes for each student
- "Mark All Present" button for convenience
- Form validation prevents duplicate entries

### Reports System
- **Daily:** Shows all students' attendance for a specific date with summary
- **Weekly:** Shows attendance summary for each student over a week
- **Monthly:** Shows comprehensive monthly statistics with percentages
- Color-coded badges (Green: ≥75%, Yellow: 50-74%, Red: <50%)

### Student Profile
- Complete student information display
- Photo display with fallback to initials
- Overall attendance percentage
- Complete attendance history with pagination
- Quick edit access

## Screenshots

### Dashboard
- Statistics cards with icons
- Recent attendance table
- Quick action cards

### Student Management
- Student list with photos
- Search functionality
- CRUD operations

### Attendance
- Daily attendance form
- Status dropdowns
- History with filters

### Reports
- Multiple report types
- PDF export
- Print functionality

## Best Practices Implemented

✅ MVC Architecture
✅ Eloquent ORM
✅ Route Model Binding
✅ Form Request Validation
✅ Blade Components
✅ Database Relationships
✅ Query Optimization
✅ CSRF Protection
✅ File Upload Security
✅ Responsive Design
✅ Clean Code Structure
✅ Proper Error Handling

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Future Enhancements

- [ ] Multiple class/section support
- [ ] SMS notifications
- [ ] Email reports
- [ ] Biometric integration
- [ ] Parent portal
- [ ] Mobile app
- [ ] Bulk import/export
- [ ] Advanced analytics
- [ ] Leave management
- [ ] Holiday calendar

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This project is open-source and available under the MIT License.

## Support

For support, please open an issue in the repository or contact the development team.

## Credits

Developed using:
- Laravel Framework
- Bootstrap
- SweetAlert2
- Bootstrap Icons
- DomPDF

---

**Version:** 1.0.0  
**Last Updated:** 2024  
**Author:** Your Name/Team
