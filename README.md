# Student Attendance Management System

A complete Student Attendance Management System built using Pure PHP, HTML, CSS, JavaScript, and MySQL, following the MVC (Model-View-Controller) architecture pattern.

## Technologies Used

- **Backend**: Core PHP 8+ (No Frameworks)
- **Frontend**: HTML5, CSS3, Vanilla JS
- **Database**: MySQL
- **Architecture**: MVC (Model-View-Controller)

## Features

- **Authentication**: Secure login/logout using password hashing.
- **Role-Based Access Control**: Admins, Teachers, and Students with specific permissions.
- **Student Management**: Full CRUD operations for student records.
- **Attendance Management**: Mark, edit, and view student attendance (Present, Absent, Late, Excused).
- **Class & Course Management**: View classes and courses.
- **Reports**: Generate and filter attendance reports by date, class, and course.
- **Dashboard**: Visual statistics and summaries.

## Installation Guide

1. **Clone or Download** the repository to your local server directory (e.g., `htdocs` for XAMPP or `www` for WAMP/MAMP).
2. **Database Setup**:
   - Create a new MySQL database named `student_attendance`.
   - Import the `database/student_attendance.sql` file into your newly created database.
3. **Configuration**:
   - Open `config/config.php`.
   - Update the `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` constants if necessary.
   - Ensure the `URLROOT` matches your local server environment (e.g., `http://localhost/student_attendance/public`).
4. **Access the Application**:
   - Navigate to the `public/` directory in your browser (e.g., `http://localhost/student_attendance/public`).

### Ubuntu / Apache2 Setup
If you are using Ubuntu with Apache2, follow these additional steps:

1. Install Apache, PHP, and MySQL if needed:
   ```bash
   sudo apt update
   sudo apt install apache2 php libapache2-mod-php php-mysql mysql-server
   ```
2. Enable Apache rewrite and restart Apache:
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```
3. Copy the project to Apache's web root:
   ```bash
   sudo cp -r /home/your-user/Desktop/student_attendancy_system /var/www/html/student_attendance
   sudo chown -R www-data:www-data /var/www/html/student_attendance
   sudo chmod -R 755 /var/www/html/student_attendance
   ```
4. Optional: create a simple Apache site configuration (replace `your-domain.local` if used):
   ```conf
   <VirtualHost *:80>
       ServerName localhost
       DocumentRoot /var/www/html/student_attendance/public
       <Directory /var/www/html/student_attendance/public>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
   Then enable it with:
   ```bash
   sudo a2ensite student_attendance.conf
   sudo systemctl reload apache2
   ```
5. Update `config/config.php` with the correct `URLROOT`, for example:
   ```php
   define('URLROOT', 'http://localhost/student_attendance/public');
   ```
6. Open `http://localhost/student_attendance/public` in your browser.

## Test Credentials

- **Admin**: `admin` / `password123`
- **Teacher**: `teacher1` / `password123`
- **Student**: `student1` / `password123`

## MVC Structure Explanation

- **`app/core/`**: Contains the engine logic (`App.php` router, `Controller.php` base controller, `Database.php` PDO wrapper).
- **`app/models/`**: Classes handling database interactions and business logic.
- **`app/controllers/`**: Classes handling HTTP requests, pulling data from Models, and loading Views.
- **`app/views/`**: HTML templates injected with PHP data.
- **`public/`**: The document root. Contains `index.php` (front controller) and static assets (CSS, JS, Images).

## Security Measures

- **SQL Injection Prevention**: Uses PDO Prepared Statements for all database queries.
- **Password Protection**: Uses `password_hash()` and `password_verify()`.
- **XSS Prevention**: User input is sanitized and escaped.
- **Access Control**: Core `Auth` class validates session and permissions before allowing route access.
