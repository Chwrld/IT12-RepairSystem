<?php

session_start();
require_once '../database/database.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$config = include('../database/database.php');

try {
    $pdo = new PDO("mysql:host={$config['host']};dbname={$config['dbname']}", 
    $config['username'],
    $config['password']
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT * FROM staff WHERE Username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    //The [Password] & [Username] is a column from the table staff
    if($user && password_verify($password, $user['Password'])) {

        $updatestmt = $pdo->prepare("UPDATE staff SET Last_Login = NOW() WHERE StaffID = ?");
        $updatestmt->execute([$user['StaffID']]);

        $_SESSION['user'] = [
            'username' => $user['Username'],
            'login_time' => time()
        ];
        header('Location: ../views/home.php');
        exit();
    } else {
        header('Location: ../index.php?error=1');
        exit();
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    header('Location: ../index.php?error=2');
    exit();
}
