# Internship Application System

A complete Core PHP web application for managing internship applications with user authentication, application submission, and admin dashboard.

## 🎯 Project Overview

This is a beginner-friendly Core PHP project that demonstrates:
- User registration and login with session-based authentication
- Internship application form submission
- Admin dashboard with JOIN queries, pagination, filters, and search functionality
- Secure database operations using PDO and prepared statements
- Password hashing and verification

## 📋 Features

### 1. User Authentication
- ✅ User registration with email uniqueness validation
- ✅ Secure login with password verification
- ✅ Session-based authentication
- ✅ Logout functionality

### 2. Internship Application Form
- ✅ Mobile number input
- ✅ Internship role selection (PHP, Video Editor, Mobile App)
- ✅ Experience level selection (Beginner, Intermediate, Advanced)
- ✅ Skills description (textarea)
- ✅ Portfolio/GitHub link
- ✅ Form validation and error handling

### 3. Admin Dashboard
- ✅ View all applications using INNER JOIN
- ✅ Pagination (5 records per page)
- ✅ Filter by Role and Experience Level
- ✅ Search by Name or Email
- ✅ Admin-only access control

### 4. Security Features
- ✅ PDO with prepared statements (prevents SQL injection)
- ✅ Password hashing using `password_hash()`
- ✅ Password verification using `password_verify()`
- ✅ Session management
- ✅ Input validation and sanitization
- ✅ XSS protection with `htmlspecialchars()`

## 🗂️ Project Structure

```
/project
  ├── db.php              # Database connection (PDO)
  ├── register.php        # User registration page
  ├── login.php           # User login page
  ├── logout.php          # Logout functionality
  ├── apply.php           # Internship application form
  ├── admin.php           # Admin dashboard
  ├── database.sql        # Database schema
  └── README.md           # This file
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB)
- Web server (Apache/Nginx) or PHP built-in server
- php-pdo and php-mysql extensions enabled

### Step 1: Database Setup

1. **Create Database:**
   ```sql
   CREATE DATABASE internship_db;
   ```

2. **Import Database Schema:**
   - Open phpMyAdmin or MySQL command line
   - Select the `internship_db` database
   - Import the `database.sql` file or run the SQL commands manually

### Step 2: Configure Database Connection

1. Open `db.php` file
2. Update the database credentials:
   ```php
   define('DB_HOST', 'localhost');      // Your MySQL host
   define('DB_NAME', 'internship_db');  // Your database name
   define('DB_USER', 'root');           // Your MySQL username
   define('DB_PASS', '');               // Your MySQL password
   ```

### Step 3: Set Up Admin User (Optional)

To access the admin panel, you need to create an admin user. You can do this in two ways:

**Option 1: Register normally, then update database**
```sql
UPDATE users SET email = 'admin@example.com' WHERE id = 1;
```

**Option 2: Insert directly into database**
```sql
INSERT INTO users (name, email, password) 
VALUES ('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Password: admin123
```

**Note:** The admin check in `login.php` and `admin.php` is based on email `admin@example.com`. You can modify this logic to use a role column instead.

### Step 4: Run the Application

**Using PHP Built-in Server:**
```bash
php -S localhost:8000
```

**Using Apache/Nginx:**
- Place project files in your web server's document root (e.g., `htdocs`, `www`, `public_html`)
- Access via: `http://localhost/project/`

### Step 5: Access the Application

1. **Registration:** `http://localhost:8000/register.php`
2. **Login:** `http://localhost:8000/login.php`
3. **Application Form:** `http://localhost:8000/apply.php` (requires login)
4. **Admin Dashboard:** `http://localhost:8000/admin.php` (requires admin login)

## 📝 Database Schema

### Table: `users`
- `id` - Primary key, auto increment
- `name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `created_at` - Registration timestamp

### Table: `applications`
- `id` - Primary key, auto increment
- `user_id` - Foreign key to users.id
- `mobile` - Mobile number
- `role` - ENUM: PHP, Video Editor, Mobile App
- `experience` - ENUM: Beginner, Intermediate, Advanced
- `skills` - TEXT field for skills description
- `portfolio_link` - URL to portfolio/GitHub
- `created_at` - Application submission timestamp

## 🔐 Security Notes

1. **Password Hashing:** All passwords are hashed using `password_hash()` with bcrypt algorithm
2. **SQL Injection Prevention:** All database queries use PDO prepared statements
3. **XSS Prevention:** All user input is escaped using `htmlspecialchars()` before display
4. **Session Security:** Sessions are used for authentication instead of storing credentials in cookies
5. **Input Validation:** All form inputs are validated before processing

## 🎓 Learning Points

This project demonstrates:

1. **PDO Database Operations:**
   - Connection handling
   - Prepared statements
   - Parameter binding
   - Error handling

2. **SQL JOIN Queries:**
   - INNER JOIN to combine users and applications tables
   - Efficient data retrieval

3. **Pagination:**
   - LIMIT and OFFSET usage
   - Page number calculation
   - Dynamic query building

4. **Filtering & Searching:**
   - Dynamic WHERE clause construction
   - Multiple filter conditions
   - LIKE queries for search

5. **Session Management:**
   - Session creation
   - Session data storage
   - Session destruction

6. **Form Handling:**
   - GET vs POST methods
   - Form validation
   - Error handling
   - Success messages

## 🐛 Troubleshooting

### Database Connection Error
- Check database credentials in `db.php`
- Ensure MySQL service is running
- Verify database exists

### Session Not Working
- Ensure `session_start()` is called before any output
- Check PHP session configuration
- Verify write permissions for session directory

### Admin Access Denied
- Ensure you're logged in with email `admin@example.com`
- Check `$_SESSION['is_admin']` is set to `true` in `login.php`
- Modify admin check logic if using different admin identification

### Pagination Not Working
- Check that `page` parameter is being passed in URL
- Verify total records count query
- Ensure LIMIT and OFFSET are correctly calculated

## 📚 Code Explanation

### Key PHP Functions Used:
- `password_hash()` - Creates secure password hash
- `password_verify()` - Verifies password against hash
- `session_start()` - Starts PHP session
- `PDO::prepare()` - Prepares SQL statement
- `PDO::execute()` - Executes prepared statement
- `htmlspecialchars()` - Escapes HTML special characters
- `filter_var()` - Validates email format

### SQL Concepts:
- **INNER JOIN:** Combines rows from two tables based on matching condition
- **LIMIT/OFFSET:** Implements pagination
- **WHERE clause:** Filters data based on conditions
- **LIKE operator:** Performs pattern matching for search

## 👨‍💻 For Interviewers

This project demonstrates:
- ✅ Core PHP proficiency (no frameworks)
- ✅ MySQL database design and queries
- ✅ Security best practices (PDO, prepared statements, password hashing)
- ✅ Session management
- ✅ Form handling and validation
- ✅ SQL JOIN operations
- ✅ Pagination implementation
- ✅ Filtering and search functionality
- ✅ Clean, readable, and commented code

## 📄 License

This project is created for educational purposes.


---

**Happy Coding! 🚀**
