<?php

session_start();
require_once '../database/database.php';

//input sanitization
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

//basic validation
if (empty($username) || empty($password)) {
    header('Location: ../index.php?error=auth');
    exit();
}

$config = include('../database/database.php');

try {
    $pdo = new PDO(
        "mysql:host={$config['host']};dbname={$config['dbname']}",
        $config['username'],
        $config['password']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //fetch staff including the status
    $stmt = $pdo->prepare("SELECT * FROM staff WHERE Username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        //check if acount is active or inactive
        if ($user['Status'] !== 'Active') {
            $_SESSION['login_error'] = "Your account is inactive.<br>Please contact the manager.";
            $_SESSION['attempted_username'] = $username;
            header('Location: ../index.php');
            exit();
        }

        //verify password
        if (password_verify($password, $user['Password'])) {
            //regenerate session ID to prevent fixation
            session_regenerate_id(true);

            //update last login date and time
            $updateStmt = $pdo->prepare("UPDATE staff SET Last_Login = NOW() WHERE StaffID = ?");
            $updateStmt->execute([$user['StaffID']]);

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
    //$_SESSION['login_attempts']++;
    $_SESSION['login_error'] = "Invalid username or password";
    $_SESSION['attempted_username'] = $username;
    //sleep(min(3, $_SESSION['login_attempts'])); 
    header('Location: ../index.php');
    exit();
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    header('Location: ../index.php?error=db_error');
    exit();
}
