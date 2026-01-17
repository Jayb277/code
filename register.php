<?php
/**
 * ============================================
 * USER REGISTRATION PAGE (register.php)
 * ============================================
 * 
 * This page handles user registration:
 * 1. Displays registration form
 * 2. Validates user input
 * 3. Checks if email already exists (UNIQUE constraint)
 * 4. Hashes password using password_hash()
 * 5. Inserts new user into database using prepared statements
 */

// Start session to check if user is already logged in
session_start();

// If user is already logged in, redirect to application form
if (isset($_SESSION['user_id'])) {
    header('Location: apply.php');
    exit;
}

// Include database connection
require_once 'db.php';

// Initialize variables for form and error messages
$name = $email = '';
$error = '';
$success = '';

// Check if form was submitted (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form inputs
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // ============================================
    // INPUT VALIDATION
    // ============================================
    
    // Validate name
    if (empty($name)) {
        $error = 'Name is required.';
    }
    // Validate email format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    }
    // Validate password length
    elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    }
    // Check if passwords match
    elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    }
    
    // If no validation errors, proceed with registration
    if (empty($error)) {
        try {
            // Check if email already exists in database
            // Using prepared statement to prevent SQL injection
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                // Email already exists
                $error = 'This email is already registered. Please use a different email.';
            } else {
                // Email is unique, proceed with registration
                
                // Hash the password using bcrypt algorithm
                // password_hash() automatically generates a secure salt
                // PASSWORD_DEFAULT uses bcrypt (currently best practice)
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert new user into database using prepared statement
                // ? placeholders are bound to actual values, preventing SQL injection
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $hashed_password]);
                
                // Registration successful
                $success = 'Registration successful! You can now <a href="login.php">login</a>.';
                
                // Clear form fields
                $name = $email = '';
            }
        } catch (PDOException $e) {
            // Handle database errors
            $error = 'Registration failed. Please try again later.';
            // In production, log the error instead of showing it
            // error_log($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #5568d3;
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #fcc;
        }
        .success {
            background: #efe;
            color: #3c3;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #cfc;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Registration</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required minlength="6">
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
            </div>
            
            <button type="submit" class="btn">Register</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>
