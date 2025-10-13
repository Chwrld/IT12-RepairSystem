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
        $query = "SELECT * FROM " . $this->table_name . " WHERE customer_id = ?";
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
                  (customer_id, brand, product, model_no, serial_no, date_in, warranty_end, category, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "issssssss", 
            $customerId, $brand, $product, $modelNo, 
            $serialNo, $dateIn, $warrantyEnd, $category, $status
        );
        
        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        return false;
    }

    public function updateAppliance($applianceId, $brand, $product, $modelNo, $serialNo, $dateIn, $warrantyEnd, $category, $status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET brand = ?, product = ?, model_no = ?, 
                      serial_no = ?, warranty_end = ?, 
                      category = ?, status = ?, date_in = ?
                  WHERE appliance_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "ssssssssi",
            $brand, $product, $modelNo, $serialNo, 
            $warrantyEnd, $category, $status, $dateIn, $applianceId
        );
        return $stmt->execute();
    }

    public function deleteAppliance($applianceId) {
        $query = "DELETE FROM " . $this->table_name . " WHERE appliance_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $applianceId);
        return $stmt->execute();
    }
}
?>