<?php

class CustomerHandler
{
    private $conn;
    private $table_name = "customer";

    private function formatResponse($success, $data = null, $message = '')
    {
        return [
            'success' => $success,
            'data' => $data,
            'message' => $message ?: ($success ? 'Operation successful' : 'Operation failed')
        ];
    }

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getTotalCustomers()
    {
        try {
            $query = "SELECT COUNT(*) as total FROM {$this->table_name}";
            $result = $this->conn->query($query);
            if ($result) {
                $row = $result->fetch_assoc();
                return (int)$row['total'];
            }
            return 0;
        } catch (Exception $e) {
            error_log('Error getting total customers: ' . $e->getMessage());
            return 0;
        }
    }

    public function getAllCustomers()
    {
        try {
            $query = "SELECT 
                    CustomerID, 
                    CONCAT(First_name, ' ', Last_name) as FullName, 
                    Address, 
                    Phone_no 
                    FROM " . $this->table_name;

            $result = $this->conn->query($query);

            $customers = [];
            while ($row = $result->fetch_assoc()) {
                $customers[] = $row;
            }

            return $this->formatResponse(true, $customers);
        } catch (Exception $e) {
            return $this->formatResponse(false, null, $e->getMessage());
        }

        return $customers;
    }

    public function getCustomerById($id)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE CustomerID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function addCustomer($first_name, $last_name, $address, $phone_no)
    {
        $query = "INSERT INTO " . $this->table_name . " 
                  (First_name, Last_name, Address, Phone_no) 
                  VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssss", $first_name, $last_name, $address, $phone_no);

        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        return false;
    }

    public function updateCustomer($id, $first_name, $last_name, $address, $phone_no)
    {
        $query = "UPDATE " . $this->table_name . " 
                  SET First_name = ?, Last_name = ?, Address = ?, Phone_no = ?
                  WHERE CustomerID = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssssi", $first_name, $last_name, $address, $phone_no, $id);
        return $stmt->execute();
    }

    public function deleteCustomer($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE CustomerID = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
