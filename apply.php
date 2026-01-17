<?php
/**
 * ============================================
 * INTERNSHIP APPLICATION FORM (apply.php)
 * ============================================
 * 
 * This page allows logged-in users to submit internship applications:
 * 1. Checks if user is logged in (session check)
 * 2. Displays application form with all required fields
 * 3. Validates form inputs
 * 4. Inserts application data into database using PDO prepared statements
 * 5. Prevents duplicate applications (optional check)
 */

// Start session to check authentication
session_start();

// Check if user is logged in
// If not, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once 'db.php';

// Get user information from session
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';

// Initialize variables
$mobile = $role = $experience = $skills = $portfolio_link = '';
$error = '';
$success = '';

// Check if form was submitted (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form inputs
    $mobile = trim($_POST['mobile'] ?? '');
    $role = $_POST['role'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $skills = trim($_POST['skills'] ?? '');
    $portfolio_link = trim($_POST['portfolio_link'] ?? '');
    
    // ============================================
    // INPUT VALIDATION
    // ============================================
    
    if (empty($mobile)) {
        $error = 'Mobile number is required.';
    }
    elseif (empty($role) || !in_array($role, ['PHP', 'Video Editor', 'Mobile App'])) {
        $error = 'Please select a valid internship role.';
    }
    elseif (empty($experience) || !in_array($experience, ['Beginner', 'Intermediate', 'Advanced'])) {
        $error = 'Please select your experience level.';
    }
    elseif (empty($skills)) {
        $error = 'Please describe your skills.';
    }
    elseif (empty($portfolio_link)) {
        $error = 'Portfolio/GitHub link is required.';
    }
    elseif (!filter_var($portfolio_link, FILTER_VALIDATE_URL)) {
        $error = 'Please enter a valid URL for portfolio link.';
    }
    
    // If no validation errors, proceed with submission
    if (empty($error)) {
        try {
            // Optional: Check if user already submitted an application
            // Uncomment the following lines if you want to prevent duplicate applications
            /*
            $stmt = $pdo->prepare("SELECT id FROM applications WHERE user_id = ?");
            $stmt->execute([$user_id]);
            if ($stmt->fetch()) {
                $error = 'You have already submitted an application.';
            } else {
            */
            
            // Insert application into database using prepared statement
            // ? placeholders prevent SQL injection
            $stmt = $pdo->prepare("INSERT INTO applications (user_id, mobile, role, experience, skills, portfolio_link) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $mobile, $role, $experience, $skills, $portfolio_link]);
            
            // Application submitted successfully
            $success = 'Application submitted successfully! Thank you for applying.';
            
            // Clear form fields
            $mobile = $role = $experience = $skills = $portfolio_link = '';
            
            // Uncomment if using duplicate check:
            // }
        } catch (PDOException $e) {
            // Handle database errors
            $error = 'Failed to submit application. Please try again later.';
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
    <title>Internship Application</title>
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
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        h2 {
            color: #333;
        }
        .user-info {
            color: #666;
        }
        .nav-links {
            margin-top: 10px;
        }
        .nav-links a {
            color: #667eea;
            text-decoration: none;
            margin-left: 15px;
        }
        .nav-links a:hover {
            text-decoration: underline;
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
        input[type="tel"],
        input[type="url"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            font-family: Arial, sans-serif;
        }
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn {
            padding: 12px 30px;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h2>Internship Application Form</h2>
                <div class="user-info">Welcome, <?php echo htmlspecialchars($user_name); ?>!</div>
            </div>
            <div class="nav-links">
                <a href="logout.php">Logout</a>
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="mobile">Mobile Number:</label>
                <input type="tel" id="mobile" name="mobile" value="<?php echo htmlspecialchars($mobile); ?>" required placeholder="e.g., +1234567890">
            </div>
            
            <div class="form-group">
                <label for="role">Internship Role:</label>
                <select id="role" name="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="PHP" <?php echo $role === 'PHP' ? 'selected' : ''; ?>>PHP Developer</option>
                    <option value="Video Editor" <?php echo $role === 'Video Editor' ? 'selected' : ''; ?>>Video Editor</option>
                    <option value="Mobile App" <?php echo $role === 'Mobile App' ? 'selected' : ''; ?>>Mobile App Developer</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="experience">Experience Level:</label>
                <select id="experience" name="experience" required>
                    <option value="">-- Select Experience --</option>
                    <option value="Beginner" <?php echo $experience === 'Beginner' ? 'selected' : ''; ?>>Beginner</option>
                    <option value="Intermediate" <?php echo $experience === 'Intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                    <option value="Advanced" <?php echo $experience === 'Advanced' ? 'selected' : ''; ?>>Advanced</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="skills">Skills:</label>
                <textarea id="skills" name="skills" required placeholder="Describe your skills, technologies you know, projects you've worked on..."><?php echo htmlspecialchars($skills); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="portfolio_link">Portfolio / GitHub Link:</label>
                <input type="url" id="portfolio_link" name="portfolio_link" value="<?php echo htmlspecialchars($portfolio_link); ?>" required placeholder="https://github.com/yourusername or https://yourportfolio.com">
            </div>
            
            <button type="submit" class="btn">Submit Application</button>
        </form>
    </div>
</body>
</html>
