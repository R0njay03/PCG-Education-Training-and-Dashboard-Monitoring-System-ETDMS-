# Philippine Coast Guard Student Portal

A comprehensive web-based system for monitoring and managing student training records for the Philippine Coast Guard. This portal tracks training across four categories: Local Training, U.S Training, Asian and Other Countries Training, and Unit Training.

## Features

- **Training Monitoring**: Track and monitor training programs across four categories
  - Local Training
  - U.S Training
  - Asian and Other Countries Training
  - Unit Training

- **Student Management**: Manage student records with service numbers, ranks, units, and contact information

- **Dashboard**: Overview of training statistics, ongoing trainings, and recent activities

- **User Authentication**: Secure login system with role-based access (Admin, Officer, Viewer)

- **Training Programs Management**: Create and manage training programs with categories, durations, and locations

- **Search and Filter**: Advanced search and filtering capabilities for students and training records

- **Responsive Design**: Modern, mobile-friendly interface built with Bootstrap 5

## Requirements

- XAMPP (or similar PHP/MySQL environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Edge, Safari)

## Installation

### Step 1: Setup Database

**Option A: Automatic Setup (Recommended)**
1. Start XAMPP and ensure MySQL is running
2. Open your web browser and navigate to: `http://localhost/PCGETDP/setup.php`
3. The setup script will automatically:
   - Create the database
   - Import all tables
   - Create the admin user
4. Click "Go to Login Page" when setup is complete

**Option B: Manual Setup**
1. Start XAMPP and ensure MySQL is running
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Import the database schema:
   - Click on "Import" tab
   - Choose file: `database/schema.sql`
   - Click "Go"

   OR use command line:
   ```bash
   mysql -u root -p < database/schema.sql
   ```

### Step 2: Configure Database Connection

1. Open `config/database.php`
2. Update database credentials if needed (default XAMPP settings):
   ```php
   private $host = "localhost";
   private $db_name = "pcg_student_portal";
   private $username = "root";
   private $password = "";
   ```

### Step 3: Setup Default Admin Password

The default admin account is created with the database import:
- **Username**: `pcgadmin`
- **Password**: `admin123`

**IMPORTANT**: Change the default password after first login!

To change the password hash manually, run:
```bash
php setup_password.php
```

### Step 4: Access the Portal

1. Open your web browser
2. Navigate to: `http://localhost/PCGETDP/`
3. Login with default credentials:
   - Username: `pcgadmin`
   - Password: `admin123`

## Project Structure

```
PCGETDP/
├── admin/              # Admin management pages
│   └── programs.php   # Training programs management
├── assets/            # Static assets
│   ├── css/
│   │   └── style.css  # Custom styles
│   └── js/
│       └── main.js    # JavaScript functions
├── config/            # Configuration files
│   ├── config.php     # Application configuration
│   └── database.php  # Database connection
├── database/          # Database files
│   └── schema.sql    # Database schema
├── includes/          # Reusable components
│   ├── header.php    # Page header/navigation
│   └── footer.php    # Page footer
├── students/          # Student management
│   └── index.php     # Student listing
├── training/          # Training modules
│   ├── local.php     # Local training monitoring
│   ├── us.php        # U.S training monitoring
│   ├── asian_other.php # Asian & other countries training
│   └── unit.php      # Unit training monitoring
├── index.php          # Dashboard
├── login.php          # Login page
├── logout.php         # Logout handler
└── profile.php        # User profile page
```

## Usage

### Dashboard

The dashboard provides an overview of:
- Total active students
- Total training programs
- Ongoing trainings
- Completed trainings (this month)
- Training distribution by type
- Recent training activities

### Training Monitoring

Each training type module allows you to:
- View all training records for that category
- Filter by status (enrolled, ongoing, completed, dropped, failed)
- Filter by specific training program
- Search by service number, student name, or program name
- View detailed information including dates, locations, and grades

### Student Management

- View all student records
- Search students by service number or name
- Filter by status (active, inactive)
- View student details including rank, unit, and contact information

### Admin Functions

Admin users can:
- Manage training programs
- Add/edit training records
- Add/edit student records
- Manage user accounts

## Database Schema

### Main Tables

- **users**: System users and authentication
- **students**: Student/personnel records
- **training_programs**: Available training programs
- **training_categories**: Training program categories
- **student_training**: Training enrollment and completion records
- **training_schedules**: Scheduled training batches

## Security Notes

1. **Change Default Password**: Immediately change the default admin password after installation
2. **Database Security**: Use strong database passwords in production
3. **File Permissions**: Ensure proper file permissions on server
4. **HTTPS**: Use HTTPS in production environments
5. **Session Security**: Sessions timeout after 30 minutes of inactivity

## Customization

### Adding New Training Types

Training types are defined in the `training_programs` table with the `training_type` field. Current types:
- `local`: Local Training
- `us`: U.S Training
- `asian_other`: Asian and Other Countries Training
- `unit`: Unit Training

### Styling

Customize the appearance by editing:
- `assets/css/style.css` - Main stylesheet
- Bootstrap 5 classes can be modified in templates

## Troubleshooting

### Database Connection Error

- Verify MySQL is running in XAMPP
- Check database credentials in `config/database.php`
- Ensure database `pcg_student_portal` exists

### Login Issues

- Verify admin user exists in database
- Check password hash is correct
- Clear browser cache and cookies

### Page Not Found

- Verify `.htaccess` file exists (if using URL rewriting)
- Check file paths are correct
- Ensure Apache mod_rewrite is enabled

## Support

For issues or questions, please contact the system administrator.

## License

This system is developed for the Philippine Coast Guard.

## Version

Current Version: 1.0.0

---

**Philippine Coast Guard Student Portal** - Training Monitoring System

