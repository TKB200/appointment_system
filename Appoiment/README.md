# Online Appointment Booking System

A premium, modern appointment booking system for Doctors, Salons, and Vehicle Services.

## Features
- **Multi-Category Booking**: specialized flows for Medical, Beauty, and Automotive services.
- **Admin Dashboard**: Secure login to view booking statistics and details.
- **Email Confirmation**: Simulated email sending upon successful booking.
- **Responsive Design**: Works on Mobile, Tablet, and Desktop.

## Setup Instructions

### 1. Database Setup
1. Open your database management tool (e.g., phpMyAdmin).
2. Create a new database named `appointment_system`.
3. Import the `database.sql` file located in this directory.

### 2. Configuration
If your database credentials differ from the defaults (User: `root`, Password: ``), update the connection settings in:
- `booking.php` (Line 3)
- `admin.php` (Line 4)
- `index.php` (Line 3 - for status checks)

### 3. Running the App
1. Move this folder to your web server's root directory (e.g., `htdocs` in XAMPP).
2. Open your browser and visit `http://localhost/Appoiment/`.

## Login Credentials
- **Admin User**: `admin`
- **Admin Password**: `admin`
