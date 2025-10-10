<?php

class CustomerHandler
{
    private $conn;
    private $table_name = "customers";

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
                    customer_id, 
                    CONCAT(first_name, ' ', last_name) as FullName, 
                    address, 
                    phone_no 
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

    public function getAllCustomersPaginated($page = 1, $itemsPerPage = 10, $search = '')
    {
        try {
            $page = max(1, intval($page));
            $itemsPerPage = max(1, intval($itemsPerPage));
            $offset = ($page - 1) * $itemsPerPage;

            $baseFrom = " FROM {$this->table_name} ";
            $where = '';
            $params = [];
            $types = '';
            if (!empty($search)) {
                $where = " WHERE first_name LIKE ? OR last_name LIKE ? OR CONCAT(first_name,' ',last_name) LIKE ? OR address LIKE ? OR phone_no LIKE ?";
                $like = "%{$search}%";
                $params = [ $like, $like, $like, $like, $like ];
                $types = 'sssss';
            }

            $countSql = "SELECT COUNT(*) as total" . $baseFrom . $where;
            if (!empty($search)) {
                $stmt = $this->conn->prepare($countSql);
                $stmt->bind_param($types, ...$params);
                $stmt->execute();
                $countRes = $stmt->get_result();
            } else {
                $countRes = $this->conn->query($countSql);
            }
            $totalRow = $countRes->fetch_assoc();
            $total = intval($totalRow['total'] ?? 0);

            $dataSql = "SELECT customer_id, CONCAT(first_name,' ',last_name) as FullName, address, phone_no" . $baseFrom . $where . " ORDER BY customer_id DESC LIMIT ? OFFSET ?";
            if (!empty($search)) {
                $stmt = $this->conn->prepare($dataSql);
                $types2 = $types . 'ii';
                $params2 = array_merge($params, [ $itemsPerPage, $offset ]);
                $stmt->bind_param($types2, ...$params2);
            } else {
                $stmt = $this->conn->prepare($dataSql);
                $stmt->bind_param('ii', $itemsPerPage, $offset);
            }
            $stmt->execute();
            $result = $stmt->get_result();

            $customers = [];
            while ($row = $result->fetch_assoc()) {
                $customers[] = $row;
            }

            $totalPages = (int)ceil($total / $itemsPerPage);
            return [
                'customers' => $customers,
                'currentPage' => $page,
                'totalPages' => $totalPages,
                'totalItems' => $total,
                'itemsPerPage' => $itemsPerPage
            ];
        } catch (Exception $e) {
            error_log('Error in getAllCustomersPaginated: ' . $e->getMessage());
            return false;
        }
    }

    public function getCustomerById($id)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE customer_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function addCustomer($first_name, $last_name, $address, $phone_no)
    {
        $query = "INSERT INTO " . $this->table_name . " 
                  (first_name, last_name, address, phone_no) 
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
                  SET first_name = ?, last_name = ?, address = ?, phone_no = ?
                  WHERE customer_id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssssi", $first_name, $last_name, $address, $phone_no, $id);
        return $stmt->execute();
    }

    public function deleteCustomer($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE customer_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>