# Role-Based Access Control (RBAC) System

## Setup Instructions

1. **Start XAMPP**
   - Start Apache and MySQL services

2. **Create Database**
   - Run setup script: Navigate to `http://localhost/midterm/setup.php`
   - Or manually create database `midtermexam` in phpMyAdmin

3. **Access the Application**
   - Navigate to: `http://localhost/midterm/public`

## Sample Users

| Username | Password | Role |
|----------|----------|------|
| admin | admin123 | Admin |
| teacher1 | teacher123 | Teacher |
| student1 | student123 | Student |
| student2 | student123 | Student |

## Features Implemented

### 1. User Authentication
- Secure login/registration system
- Password hashing
- Session management

### 2. Role-Based Dashboard
- **Admin Dashboard**: User management, system statistics
- **Teacher Dashboard**: Course management, student grades
- **Student Dashboard**: Course enrollment, assignments

### 3. Dynamic Navigation
- Role-specific menu items
- User profile dropdown with role badge

### 4. Security Features
- Authentication filter
- Role-based access control
- Protected routes
- Session validation

### 5. Bootstrap UI
- Responsive design
- Modern interface
- Role-specific color coding
- Interactive components

## File Structure

```
app/
├── Controllers/
│   └── Auth.php              # Authentication controller
├── Models/
│   └── UserModel.php         # User model with validation
├── Views/
│   ├── auth/
│   │   ├── login.php         # Login form
│   │   ├── register.php      # Registration form
│   │   └── dashboard.php     # Role-based dashboard
│   └── templates/
│       ├── header.php        # Navigation header
│       └── footer.php        # Footer template
├── Filters/
│   └── AuthFilter.php        # Authentication filter
├── Database/
│   ├── Migrations/
│   │   └── CreateUsersTable.php
│   └── Seeds/
│       └── UserSeeder.php
└── Config/
    ├── Routes.php            # Application routes
    └── Filters.php           # Filter configuration
```

## Testing the Application

1. **Registration**: Create new users with different roles
2. **Login**: Test with sample users
3. **Dashboard**: Verify role-specific content
4. **Navigation**: Check role-based menu items
5. **Access Control**: Try accessing restricted areas
6. **Logout**: Test session termination

## Security Measures

- Password hashing using PHP's `password_hash()`
- SQL injection prevention with Query Builder
- XSS protection with CodeIgniter's built-in escaping
- CSRF protection (can be enabled in filters)
- Session-based authentication
- Role-based authorization