<?php

session_start();
require_once '../backend/handlers/Database.php';

// Set up error logging
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/auth_debug.log');

//input sanitization
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

error_log("Login attempt - Username: " . $username);

//basic validation
if (empty($username) || empty($password)) {
    error_log("Empty username or password");
    header('Location: ../index.php?error=auth');
    exit();
}

try {
    $db = new Database();
    $conn = $db->getConnection();

    //fetch staff including the status
    $stmt = $conn->prepare("SELECT * FROM staff WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        error_log("User found - ID: " . $user['StaffID']);
        error_log("Stored password hash: " . $user['Password']);
        error_log("Account status: " . $user['Status']);

        //check if account is active or inactive
        if ($user['Status'] !== 'Active') {
            error_log("Account is inactive");
            $_SESSION['login_error'] = "Your account is inactive.<br>Please contact the manager.";
            $_SESSION['attempted_username'] = $username;
            header('Location: ../index.php');
            exit();
        }

        //verify password
        $verified = password_verify($password, $user['Password']);
        error_log("Password verification result: " . ($verified ? "Success" : "Failed"));
        error_log("Attempted password: " . $password);
        error_log("Stored hash: " . $user['Password']);

        if ($verified) {
            //regenerate session ID to prevent fixation
            session_regenerate_id(true);

            //update last login date and time
            $updateStmt = $conn->prepare("UPDATE staff SET Last_Login = NOW() WHERE StaffID = ?");
            $updateStmt->bind_param("i", $user['StaffID']);
            $updateStmt->execute();

            //store minimal user data in session
            $_SESSION['user'] = [
                'id' => $user['StaffID'],
                'username' => $user['Username'],
                'role' => $user['Role'],
                'status' => $user['Status'], //track status in session
                'login_time' => time()
            ];

            header('Location: ../views/home.php');
            exit();
        }
    }

    //generic error dont reveal if account exists
    //failed attempts with password
    $_SESSION['login_error'] = "Invalid username or password";
    $_SESSION['attempted_username'] = $username;
    header('Location: ../index.php');
    exit();
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
    header('Location: ../index.php?error=db_error');
    exit();
}
