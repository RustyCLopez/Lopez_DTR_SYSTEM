# DTR (Daily Time Record) System Documentation

## Project Overview

The DTR System is a comprehensive web application designed to manage employee time-in and time-out records. It provides separate interfaces for administrators and regular users with role-based access control.

### Features
- User registration and authentication
- Role-based access (Admin and Faculty)
- Time In/Out recording
- Profile management with image upload
- User management (Admin only)
- Report generation
- Time records tracking
- Responsive design

## Technology Stack

- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS, JavaScript
- **Framework**: Bootstrap 5
- **Icons**: Font Awesome

## Database Schema

### Table: `users`
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    user_type ENUM('faculty', 'admin') NOT NULL DEFAULT 'faculty',
    profile_picture VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);
```

## File Structure

```
DTR1/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── images/
│   │   ├── default.png
│   │   └── profile_pics/ (for uploaded images)
│   └── js/
│       └── main.js
├── includes/
│   ├── db_connect.php
│   └── session.php
├── admin_dashboard.php
├── admin_home.php
├── admin_reports.php
├── admin_settings.php
├── admin_time_records.php
├── delete_account.php
├── dtr_db.sql
├── index.php
├── login.php
├── logout.php
├── profile.php
├── register.php
├── user_home.php
├── user_records.php
├── user_reports.php
├── user_schedule.php
└── documentation.md
```

## Installation Instructions

1. Copy the project files to your web server (e.g., XAMPP's htdocs folder)
2. Create a MySQL database named `dtr_db`
3. Import the `dtr_db.sql` file to create the necessary tables
4. Update the database connection settings in `includes/db_connect.php` if needed
5. Access the application through your web browser

## User Roles

### Admin
- Full access to all system features
- User management (add, delete, view users)
- Time records management
- Report generation
- System configuration

### Faculty/User
- Time In/Out recording
- Profile management
- View personal records
- View personal reports
- View personal schedule

## Pages Overview

### Public Pages
- **register.php**: User registration
- **login.php**: User login
- **index.php**: Redirects users to appropriate dashboard

### User Dashboard Pages
- **user_home.php**: Main user dashboard
- **user_records.php**: View personal time records
- **user_reports.php**: Generate personal reports
- **user_schedule.php**: View work schedule
- **profile.php**: Manage profile information

### Admin Dashboard Pages
- **admin_home.php**: Main admin dashboard
- **admin_dashboard.php**: User management
- **admin_reports.php**: System reports
- **admin_time_records.php**: Time records management
- **admin_settings.php**: System settings

### Shared Pages
- **logout.php**: User logout
- **delete_account.php**: Account deletion

## Screenshot Spaces

### Login Page
![Login Page](assets/images/screenshots/login.png)

### Registration Page
![Registration Page](assets/images/screenshots/register.png)

### User Dashboard
![User Dashboard](assets/images/screenshots/user_dashboard.png)

### Admin Dashboard
![Admin Dashboard](assets/images/screenshots/admin_dashboard.png)

### Profile Page
![Profile Page](assets/images/screenshots/profile.png)

### Time Records
![Time Records](assets/images/screenshots/time_records.png)

### User Management (Admin)
![User Management](assets/images/screenshots/user_management.png)

### Reports Page
![Reports Page](assets/images/screenshots/reports.png)

## Security Features

1. **Password Hashing**: All passwords are hashed using PHP's password_hash function
2. **SQL Injection Prevention**: Prepared statements are used for all database queries
3. **Session Management**: Secure session handling with proper validation
4. **File Upload Security**: Validation of file types and sizes for profile pictures
5. **Role-Based Access Control**: Different permissions for admin and regular users

## Responsive Design

The application is built with Bootstrap 5 to ensure:
- Mobile-friendly interface
- Responsive layouts
- Cross-browser compatibility
- Professional appearance

## Customization Options

### Styling
- Color schemes can be modified in `assets/css/style.css`
- CSS variables are defined for easy theme changes
- Bootstrap classes can be customized as needed

### Functionality
- Time tracking features can be enhanced
- Additional report types can be added
- More user roles can be implemented
- Additional fields can be added to user profiles

## Database Management

### Default Users
The system includes two default users after database setup:
- Admin: username: `admin`, password: `password` (hashed)
- Faculty: username: `faculty`, password: `password` (hashed)

### Data Storage
- User data is stored in the `users` table
- Profile pictures are stored in `assets/images/profile_pics/`
- Active status is tracked with the `is_active` field

## Troubleshooting

### Common Issues
1. **Database Connection Errors**: Verify database credentials in `includes/db_connect.php`
2. **Image Upload Issues**: Check that `assets/images/profile_pics/` directory exists and is writable
3. **Session Issues**: Ensure PHP sessions are properly configured on the server

### Security Notes
- Change default admin credentials after installation
- Regularly backup the database
- Monitor user access and activities
- Keep PHP and MySQL updated

## Future Enhancements

Potential improvements for future versions:
- Real time tracking with actual time records table
- Email notifications
- Advanced reporting features
- Mobile app integration
- Biometric integration
- Overtime calculation
- Leave management

## License

This project is created for educational and demonstration purposes.

## Support

For technical support, please contact the development team.