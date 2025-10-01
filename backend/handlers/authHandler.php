<?php

class AuthHandler {
    private $pdo;

    public function __construct() {
        $config = include(__DIR__ . '/../../database/database.php');
        $this->pdo = new PDO(
            "mysql:host={$config['host']};dbname={$config['dbname']}",
            $config['username'],
            $config['password']
        );
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function login($username, $password) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM users WHERE Username = ? AND STATUS = 'active'
            ");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if($user && password_verify($password, $user['Password'])) {
                error_log("Password verified for user: " . $user['UserID']);

                //generate token session
                $sessionToken = bin2hex(random_bytes(32));

                //store session in db - with error checking
                $stmt = $this->pdo->prepare("
                    INSERT INTO user_sessions (UserID, SessionToken, ExpiresAt, IPAddress, UserAgent) 
                    VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 8 HOUR), ?, ?)
                ");

                $insertResult = $stmt->execute([
                    $user['UserID'],
                    $sessionToken,
                    $_SERVER['REMOTE_ADDR'],
                    $_SERVER['HTTP_USER_AGENT']
                ]);

                error_log("Session insert result: " . ($insertResult ? 'SUCCESS' : 'FAILED'));
                error_log("Session token generated: " . $sessionToken);
                error_log("UserID: " . $user['UserID']);

                /*if (!$insertResult) {
                    error_log("Session insert error: " . print_r($stmt->errorInfo(), true));
                }*/

                if($this->pdo->inTransaction()) {
                    $this->pdo->commit();
                    error_log("Transaction committed");
                }

                // Check if session was actually inserted
                $checkStmt = $this->pdo->prepare("SELECT * FROM user_sessions WHERE SessionToken = ?");
                $checkStmt->execute([$sessionToken]);
                $insertedSession = $checkStmt->fetch(PDO::FETCH_ASSOC);
                error_log("Session verification: " . ($insertedSession ? 'FOUND' : 'NOT FOUND'));

                if ($insertedSession) {
                    error_log("Session ID: " . $insertedSession['SessionID']);
                    error_log("Session Expires: " . $insertedSession['ExpiresAt']);
                    error_log("Session IsActive: " . $insertedSession['IsActive']);
                }
                
                //update last login
                $stmt = $this->pdo->prepare("UPDATE users SET LastLogin = NOW() WHERE UserID = ?");
                $stmt->execute([$user['UserID']]);

                //set session variables
                $_SESSION['user'] = [
                    'user_id' => $user['UserID'],
                    'username' => $user['Username'],
                    'user_type' => $user['UserType'],
                    'full_name' => $user['FullName'],
                    'session_token' => $sessionToken,
                    'login_time' => time()
                ];

                error_log("Session set in PHP: " . $_SESSION['user']['session_token']);

                 return [
                    'success' => true,
                    'user_type' => $user['UserType'],
                    'message' => 'Login successful'
                ];

            }

            return ['success' => false, 'message' => 'Invalid username or password'];

        } catch (PDOException $e) {
            error_log("Auth Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    } 

    public function validateSession() {
        error_log("=== VALIDATE SESSION DEBUG ===");
        if(!isset($_SESSION['user']['session_token'])) {
             error_log("No session token in session");
            return false;
        }

        try {
            $sessionToken = $_SESSION['user']['session_token'];
        error_log("Validating token: " . substr($sessionToken, 0, 16) . "...");

            $stmt = $this->pdo->prepare("
                SELECT us.*, u.UserType, u.Status, u.FullName
                FROM user_sessions us
                JOIN users u ON us.UserID = u.UserID
                WHERE us.SessionToken = ? AND us.IsActive = TRUE AND us.ExpiresAt > NOW()
            ");
            $stmt->execute([$_SESSION['user']['session_token']]);
            $session = $stmt->fetch(PDO::FETCH_ASSOC);

            if($session) {
                error_log("Session found in DB, Status: " . $session['Status']);
                error_log("Session details - ID: " . $session['SessionID'] . ", UserID: " . $session['UserID'] . ", IsActive: " . $session['IsActive'] . ", ExpiresAt: " . $session['ExpiresAt']);

                if($session['Status'] == 'active') {
                    $newExpires = date('Y-m-d H:i:s', strtotime('+8 hours'));
                    $stmt = $this->pdo->prepare("
                        UPDATE user_sessions SET ExpiresAt = ? WHERE SessionToken = ?
                    ");
                    $stmt->execute([$newExpires, $sessionToken]);
                    error_log("Session validated successfully");
                    return $session;
                } else {
                    error_log("User account is not active");
                }
            } else {
                error_log("No active session found in database");
                // Let's check if the session exists at all (even if inactive/expired)
                $checkStmt = $this->pdo->prepare("SELECT * FROM user_sessions WHERE SessionToken = ?");
                $checkStmt->execute([$sessionToken]);
                $anySession = $checkStmt->fetch(PDO::FETCH_ASSOC);
                error_log("Any session with this token: " . ($anySession ? 'EXISTS' : 'NOT EXISTS'));
                if ($anySession) {
                    error_log("But session is IsActive: " . $anySession['IsActive'] . ", ExpiresAt: " . $anySession['ExpiresAt']);
                }
            }

            return false;
        } catch (PDOException $e) {
            error_log("Session Validation Error: " . $e->getMessage());
            return false;
        }
    }

    public function logout() {
        if(isset($_SESSION['user']['session_token'])) {
            try {
                //mark session as inactive in database
                $stmt = $this->pdo->prepare("
                    UPDATE user_sessions SET IsActive = FALSE WHERE SessionToken = ?
                ");
                $stmt->execute([$_SESSION['user']['session_token']]);
           
            } catch (PDOException $e) {
                error_log("Logout Error: " . $e->getMessage());
            }
        }

        //clear session
        $_SESSION = [];
        session_destroy();
    }

    public function requireAuth($accessLevel = 'any') {
        $session = $this->validateSession();

        if(!$session) {
            header("Location: ../index.php");
            exit();
        }

        $userType = $session['UserType'];

        switch($accessLevel) {
            case 'admin':
                if($userType !== 'admin') {
                    header("Location: ../index.php");
                    exit();
                }
                break;

            case 'employee':
                if($userType !== 'staff') {
                    header("Location: ../index.php");
                    exit();
                }
                break;

            case 'both': //both admin and staff
                if(!in_array($userType, ['admin', 'staff'])) {
                    header("Location: ../index.php");
                    exit();
                }
                break;

            case 'any': //any but rarely use it
            
            default:
                break;
        }
        // error_log("=== REQUIRE AUTH DEBUG ===");
        // error_log("Session token: " . ($_SESSION['user']['session_token'] ?? 'NOT SET'));
        
        // $session = $this->validateSession();
        // error_log("Validation result: " . ($session ? 'VALID' : 'INVALID'));

        // if(!$session) {
        //     error_log("No valid session, redirecting to login");
        //     header("Location: ../../index.php");
        //     exit();
        // }

        // if($requiredType && $session['UserType'] !== $requiredType) {
        //     error_log("User type mismatch. Required: $requiredType, Actual: " . $session['UserType']);
        //     header("Location: ../../unauthorized.php");
        //     exit();
        // }

        // error_log("Auth successful for user: " . $session['UserType']);
        return $session;
    }

    public function cleanExpiredSessions() {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE user_sessions SET IsActive = FALSE WHERE ExpiresAt < NOW()
            ");
            $stmt->execute();
        } catch (PDOException $e) {
            error_log("Session Cleanup Error: " . $e->getMessage());
        }
    }

    public function getSessionTimeLeft() {
        if(!isset($_SESSION['user']['session_token'])) {
            return 0;
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT TIMESTAMPDIFF(SECOND, NOW(), ExpiresAt) as seconds_left
                FROM user_sessions
                WHERE SessionToken = ? AND IsActive = TRUE
            ");
            $stmt->execute([$_SESSION['user']['session_token']]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result ? max(0, $result['seconds_left']) : 0;  
        } catch (PDOException $e) {
            error_log("Session time left error: " . $e->getMessage());
            return 0;
        }
    }

    public function extendSession() {
        if(!isset($_SESSION['user']['session_token'])) {
            return false;
        }

        try {
            $stmt = $this->pdo->prepare("
                UPDATE user_sessions SET ExpiresAt = DATE_ADD(NOW(), INTERVAL 8 HOUR)
                WHERE SessionToken = ?
            ");
            return $stmt->execute([$_SESSION['user']['session_token']]);
        } catch (PDOException $e) {
            error_log("Extend session token: " . $e->getMessage());
            return false;
        }
    }

    /*
    // Admin-only function to create new users
    public function createUser($username, $password, $email, $userType, $fullName) {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare(
                "INSERT INTO users (Username, Password, Email, UserType, FullName) 
                 VALUES (?, ?, ?, ?, ?)"
            );
            return $stmt->execute([$username, $hashedPassword, $email, $userType, $fullName]);
        } catch (PDOException $e) {
            error_log("Create User Error: " . $e->getMessage());
            return false;
        }
    }
    
    */
}