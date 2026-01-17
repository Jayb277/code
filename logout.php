<?php
/**
 * ============================================
 * USER LOGOUT PAGE (logout.php)
 * ============================================
 * 
 * This page handles user logout:
 * 1. Starts session
 * 2. Destroys all session data
 * 3. Redirects to login page
 * 
 * IMPORTANT: Always destroy sessions properly to prevent session hijacking
 */

// Start session (required to access session data)
session_start();

// Destroy all session data
// This removes all variables stored in $_SESSION
session_unset();

// Destroy the session itself
// This removes the session cookie and session file on server
session_destroy();

// Redirect to login page
header('Location: login.php');
exit;
