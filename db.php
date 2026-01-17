<?php
/**
 * ============================================
 * DATABASE CONNECTION FILE (db.php)
 * ============================================
 * 
 * This file establishes a PDO connection to MySQL database.
 * PDO (PHP Data Objects) provides a secure way to interact with databases
 * using prepared statements, which prevents SQL injection attacks.
 * 
 * IMPORTANT: Update the database credentials below before using!
 */

// Database configuration
// Change these values according to your MySQL setup
define('DB_HOST', 'localhost');      // Database server (usually 'localhost')
define('DB_NAME', 'internship_db');  // Your database name
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASS', '');               // Your MySQL password (empty for XAMPP default)
define('DB_CHARSET', 'utf8mb4');     // Character encoding

/**
 * Create PDO connection
 * 
 * PDO is preferred over mysqli because:
 * - Works with multiple database types
 * - Better error handling
 * - Supports prepared statements natively
 * - More secure by default
 */
try {
    // DSN (Data Source Name) - tells PDO which database to connect to
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    // PDO options for security and error handling
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Return associative arrays by default
        PDO::ATTR_EMULATE_PREPARES   => false,                    // Use real prepared statements
    ];
    
    // Create the PDO connection object
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    // If connection fails, show error message
    // In production, you might want to log this instead of displaying it
    die("Database connection failed: " . $e->getMessage());
}

/**
 * $pdo is now available in any file that includes this file
 * Example usage:
 * require_once 'db.php';
 * $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
 * $stmt->execute([$email]);
 */
