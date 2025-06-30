<?php

class PartsHandler {
    private $conn;
    private $table_name = "parts";

    private function formatResponse($success, $data = null, $message = '') {
        return [
            'success' => $success,
            'data' => $data,
            'message' => $message ?: ($success ? 'Operation successful' : 'Operation failed')
        ];
    }

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllParts() {
        try {
            $query = "SELECT * FROM " . $this->table_name;
        
            $result = $this->conn->query($query);

            $parts = [];
            while ($row = $result->fetch_assoc()) {
                $parts[] = $row;
            }

            return $this->formatResponse(true, $parts);
        } catch (Exception $e) {
            return $this->formatResponse(false, null, $e->getMessage());
        }

        return $parts;
    }

    public function getPartsById($id){
        $query = "SELECT * FROM " . $this->table_name . " WHERE PartID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    } 

    public function addParts($parts_no, $description, $price, $quantity_stock) {
        $query = "INSERT INTO " . $this->table_name . "
                 (Part_No, Description, Price, Quantity_Stock) VALUES (?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ssdi', $parts_no, $description, $price, $quantity_stock);

        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        return false;
    }

    public function updateParts($id, $parts_no, $description, $price, $quantity_stock) {
        $query = "UPDATE " . $this->table_name . " 
                  SET Part_No = ?, Description = ?, Price = ?, Quantity_Stock = ? 
                  WHERE PartID = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ssdii', $parts_no, $description, $price, $quantity_stock, $id);
        return $stmt->execute();
    }

    public function deleteParts($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE PartID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

}