<?php

class StaffsHandler {
    private $conn;
    private $table_name = "staff";

    private function formatResponse($success, $data = null, $message = '' ) {
        return [
            'success' => $success,
            'data' => $data,
            'message' => $message ?: ($success ? 'Operation successful' : 'Operation failed')
        ];
    }

    private function formatTime($datetime) {
        if(empty($datetime)) return '';
        $timestamp = strtotime($datetime);
        return date('Y-m-d g:ia', $timestamp);
    }

    private function formatDate($datetime) {
        if(empty($datetime)) return '';
        $datestamp = strtotime($datetime);
        return date("Y-m-d", $datestamp);
    }

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllStaffs() {
        try {
            $query = "SELECT * FROM " . $this->table_name;

            $result = $this->conn->query($query);

            $staffs = [];
            while($row = $result->fetch_assoc()) {
                $row['Last_Login'] = $this->formatTime($row['Last_Login']);
                $row['Date_Created'] = $this->formatDate($row['Date_Created']); 
                $staffs[] = $row;
            }

            return $this->formatResponse(true, $staffs);
        } catch (Exception $e) {
            return $this->formatResponse(false, null, $e->getMessage());
        }

        return $staffs;
    }

    public function getStaffsById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE StaffID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
       
        return $result->fetch_assoc();
    }

    public function addStaffs($fullname, $username, $email, $password, $role, $status) {
        $hashedpassword = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO " . $this->table_name . " 
                    (Fullname, Username, Email, Password, Role, Status) VALUES (?, ?, ?, ?, ?, ?)";
                    
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ssssss', $fullname, $username, $email, $hashedpassword, $role, $status);

        if($stmt->execute()) {
            return $stmt->insert_id;
        }
        return false;
    }

    public function updateStaffs($id, $fullname, $username, $email, $password, $role, $status) {
       if($password !== null) {
        $hashedpassword = password_hash($password, PASSWORD_DEFAULT);

        $query = "UPDATE " . $this->table_name . "  SET Fullname = ?, Username = ?, Email = ?, Password = ?, Role = ?, Status = ?
                    WHERE StaffID = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('ssssssi', $fullname, $username, $email, $hashedpassword, $role, $status, $id);
       } else {
            $query = "UPDATE " . $this->table_name . "
                SET Fullname = ?, Username = ?, Email = ?, Role = ?, Status = ?
                WHERE StaffID = ?";
            $stmt = $this->conn->prepare($query);
             $stmt->bind_param('sssssi', $fullname, $username, $email, $role, $status, $id);
       }
        return $stmt->execute();
    }

    public function verifyCurrentPassword($staffId, $currentPassword) {
       try {
        $query = "SELECT Password FROM " . $this->table_name . " WHERE StaffID = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $staffId);
        $stmt->execute();

        $result = $stmt->get_result();
        $staff = $result->fetch_assoc();

        if(!$staff) {
            return [
                'success' => false,
                'verified' => false,
                'message' => 'Staff not found'
            ];
        }

        $isValid = password_verify($currentPassword, $staff['Password']);
        
        return [
            'success' => true,
            'verified' => $isValid,
            'message' => $isValid ? 'Password verified' : 'Incorrect password'
        ];

       } catch (Exception $e) {
            return [
                'success' => false,
                'verified' => false,
                'message' => 'Verification error: ' . $e->getMessage()
            ];
       }
    }

    public function deleteStaffs($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE StaffID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

}