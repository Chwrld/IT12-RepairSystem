<?php
class ApplianceHandler {
    private $conn;
    private $table_name = "appliances";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllAppliances() {
        $query = "SELECT * FROM " . $this->table_name;
        $result = $this->conn->query($query);

        $appliances = [];
        while($row = $result->fetch_assoc()) {
            $appliances[] = $row;
        }

        return $appliances;
    }

    public function getAppliancesByCustomerId($customerId) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE CustomerID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $appliances = [];
        while ($row = $result->fetch_assoc()) {
            $appliances[] = $row;
        }
        return $appliances;
    }

    public function addAppliance($customerId, $brand, $product, $modelNo, $serialNo, $dateIn, $warrantyEnd, $category, $status) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (CustomerID, Brand, Product, Model_No, Serial_No, Warranty_end, Category, Status, Date_in) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "issssssss", 
            $customerId, $brand, $product, $modelNo, 
            $serialNo, $warrantyEnd, $category, $status, $dateIn
        );
        
        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        return false;
    }

    public function updateAppliance($applianceId, $brand, $product, $modelNo, $serialNo, $dateIn, $warrantyEnd, $category, $status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET Brand = ?, Product = ?, Model_No = ?, 
                      Serial_No = ?, Warranty_end = ?, 
                      Category = ?, Status = ?, Date_in = ?
                  WHERE ApplianceID = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "ssssssssi",
            $brand, $product, $modelNo, $serialNo, 
            $warrantyEnd, $category, $status, $dateIn, $applianceId
        );
        return $stmt->execute();
    }

    public function deleteAppliance($applianceId) {
        $query = "DELETE FROM " . $this->table_name . " WHERE ApplianceID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $applianceId);
        return $stmt->execute();
    }
}