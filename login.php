<?php
/**
 * ============================================
 * USER LOGIN PAGE (login.php)
 * ============================================
 * 
 * This page handles user authentication:
 * 1. Displays login form
 * 2. Validates email and password
 * 3. Verifies password using password_verify()
 * 4. Creates PHP session upon successful login
 * 5. Redirects to application form after login
 */

// Start session to manage user authentication
session_start();

// If user is already logged in, redirect to application form
if (isset($_SESSION['user_id'])) {
    header('Location: apply.php');
    exit;
}

// Include database connection
require_once 'db.php';

// Initialize variables
$email = '';
$error = '';

// Check if form was submitted (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form inputs
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // ============================================
    // INPUT VALIDATION
    // ============================================
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        try {
            // Find user by email using prepared statement
            // This prevents SQL injection attacks
            $stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            // Check if user exists and password is correct
            if ($user && password_verify($password, $user['password'])) {
                // Password is correct - create session
                
                // Store user information in session
                // Sessions are stored on the server, not in cookies (more secure)
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                
                // Check if user is admin (email-based check)
                // You can modify this logic based on your requirements
                // For example, you could add a 'role' column to users table
                if ($email === 'admin@example.com') {
                    $_SESSION['is_admin'] = true;
                }
                
                // Redirect to application form
                header('Location: apply.php');
                exit;
            } else {
                // Invalid email or password
                // Don't reveal which one is wrong (security best practice)
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            // Handle database errors
            $error = 'Login failed. Please try again later.';
            // In production, log the error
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
    <title>User Login</title>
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
        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .register-link a {
            color: #667eea;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Login</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Login</button>
        </form>
        
        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>
</body>
</html>
