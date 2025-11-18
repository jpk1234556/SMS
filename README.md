# Scholarship Management System

This is a complete Scholarship Management System that allows administrators to manage students, sponsors, and scholarships, while allowing sponsors to track their sponsored scholars.

## Features

### Admin Features
- Manage students (add, edit, delete)
- Manage sponsors (add, edit, delete)
- Assign students to sponsors
- Track education progress
- Generate reports
- View dashboard with system statistics

### Sponsor Features
- View sponsored scholars
- Track scholar progress
- View payment history
- Update profile information
- View dashboard with sponsorship statistics

## Installation

1. Set up a web server with PHP and MySQL (e.g., XAMPP, WAMP, or LAMP)
2. Clone or copy this project to your web server's document root
3. Create a MySQL database named `scholarship`
4. Execute the SQL scripts in the `database/` folder:
   - First run `schema.sql` to create the database structure
   - Then run `update_schema.sql` to update the schema with the sponsor relationship
5. Update the database configuration in `backend/config.php` if needed
6. Access the system through your web browser

## Default Users

- Admin user:
  - Username: `admin`
  - Password: `admin`
  
- Sponsor user:
  - Username: `sponsor`
  - Password: `sponsor`

## Usage

1. Log in with either the admin or sponsor account
2. Navigate through the system using the menu options
3. Admins can manage all aspects of the system
4. Sponsors can view and track their sponsored scholars

## System Architecture

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL
- Authentication: Session-based

## Removing Simulated Data

All simulated/fake data has been removed from the system. The system now works entirely with real data from the database for both admin and sponsor users.

## API Endpoints

All frontend components communicate with backend API endpoints to fetch and update data:
- `/backend/api/dashboard.php` - Admin dashboard statistics
- `/backend/api/students.php` - Student management
- `/backend/api/sponsors.php` - Sponsor management
- `/backend/api/sponsor-dashboard.php` - Sponsor dashboard statistics
- `/backend/api/sponsor-profile.php` - Sponsor profile information
- `/backend/api/sponsor-scholars.php` - Sponsored scholars
- `/backend/api/sponsor-payments.php` - Payment history
- `/backend/api/sponsor-progress.php` - Progress reports

## Security

- Passwords are securely hashed using PHP's `password_hash()` function
- SQL injection prevention using prepared statements
- Session-based authentication
- Role-based access control (admin vs sponsor)

## Testing

Run `test_system.php` to verify that all components are working correctly.
