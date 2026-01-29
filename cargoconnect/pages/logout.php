<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get user name before destroying session
$user_name = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'User';

// Clear all session variables
$_SESSION = array();

// Delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000,
        $params["path"], 
        $params["domain"],
        $params["secure"], 
        $params["httponly"]
    );
}

// Destroy the session
if (session_destroy()) {
    // Start a new session for the flash message
    session_start();
    
    // Set success message
    $_SESSION['flash_message'] = "You have been logged out successfully. See you again soon, $user_name!";
    $_SESSION['flash_type'] = 'success';
    
    // Log the logout activity
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $log_message = "[" . date('Y-m-d H:i:s') . "] User $user_name ($ip) logged out\n";
    $log_dir = __DIR__ . '/../logs/';
    if (!file_exists($log_dir)) {
        mkdir($log_dir, 0777, true);
    }
    error_log($log_message, 3, $log_dir . 'activity.log');
} else {
    // Start new session for error message
    session_start();
    $_SESSION['flash_message'] = "There was an issue logging out. Please try again.";
    $_SESSION['flash_type'] = 'error';
}

// Redirect to home page
header("Location: " . SITE_URL . "index.php?page=home");
exit();
?>