<?php
require_once __DIR__ . '/../bootstrap.php';

error_log("=== AUTH DEBUG ===");
error_log("SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME']);
error_log("REQUEST_URI: " . $_SERVER['REQUEST_URI']);
error_log("PHP_SELF: " . $_SERVER['PHP_SELF']);
error_log("HTTP_HOST: " . $_SERVER['HTTP_HOST']);

error_log("Login attemp - Username: " . ($_POST['username'] ?? 'empty'));

require __DIR__ . '/../backend/handlers/authHandler.php';

session_start(); //very important session point!!!

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if(empty($username) || empty($password)) {
    header('Location: ../index.php?error=auth');
    exit();
}

try {
    $auth = new AuthHandler();
    error_log("AuthHandler created successfully");

    $auth->cleanExpiredSessions();

    $result = $auth->login($username, $password);
    error_log("Login result: " . print_r($result, true)); 

    if ($result['success']) {
        error_log("Login successful, redirecting to: " . $result['user_type'] . " dashboard");

        $adminPath = __DIR__ . '/../views/admin/admin_dashboard.php';
        $staffPath = __DIR__ . '/../views/staff/staff_dashboard.php';

        error_log("Admin dashboard path: " . $adminPath);
        error_log("Admin dashboard exists: " . (file_exists($adminPath) ? 'YES' : 'NO'));
        error_log("Staff dashboard path: " . $staffPath);
        error_log("Staff dashboard exists: " . (file_exists($staffPath) ? 'YES' : 'NO'));

        error_log("Current directory: " . __DIR__);
        error_log("Document root: " . $_SERVER['DOCUMENT_ROOT']);

        // Calculate base URL dynamically for proper redirects
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'];
        $scriptDir = dirname(dirname($_SERVER['SCRIPT_NAME'])); // Go up from /authentication to project root
        $baseUrl = "$protocol://$host$scriptDir";

        error_log("Calculated base URL: " . $baseUrl);

        // Redirect based on user type using absolute URLs
        if($result['user_type'] === 'admin') {
            $redirectUrl = "$baseUrl/views/admin/admin_dashboard.php";
            error_log("Redirecting to: " . $redirectUrl);
            header("Location: $redirectUrl");
        } else {
            $redirectUrl = "$baseUrl/views/staff/staff_dashboard.php";
            error_log("Redirecting to: " . $redirectUrl);
            header("Location: $redirectUrl");
        }
        exit();
    } else {
        error_log("Login failed: " . $result['message']);
        $_SESSION['login_error'] = $result['message'];
        $_SESSION['attempted_username'] = $username;
        
        // Use absolute URL for failed login redirect too
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'];
        $scriptDir = dirname(dirname($_SERVER['SCRIPT_NAME']));
        $baseUrl = "$protocol://$host$scriptDir";
        
        header("Location: $baseUrl/index.php");
        exit();
    }
} catch (Exception $e) {
    error_log("Exception in auth.php: " . $e->getMessage());
    $_SESSION['login_error'] = "System error: " . $e->getMessage();
    
    // Use absolute URL for exception redirect too
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $scriptDir = dirname(dirname($_SERVER['SCRIPT_NAME']));
    $baseUrl = "$protocol://$host$scriptDir";
    
    header("Location: $baseUrl/index.php");
    exit();
}
?>