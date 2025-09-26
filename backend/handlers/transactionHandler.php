<?php

class TransactionHandler {
    private $conn;
    private $transaction_table = "transaction";

    private function formatResponse($success, $data = null, $message = '') {
        return [
            'success' => $success,
            'data' => $data,
            'message' => $message ?: ($success ? 'Operation successful' : 'Operation failed')
        ];
    }

     private function formatDate1($date) {
        if(empty($date)) return '';
        $datestamp = strtotime($date);
        return date("Y-m-d", $datestamp);
    }      

    private function formatDate2($date) {
        if(empty($date)) return '';
        $datestamp = strtotime($date);
        return date("m/d/Y", $datestamp);
    }        

    public function __construct($db) {
        $this->conn = $db;
    }

    //show data to the table in the transaction page
    public function getAllTransactions() {
        try {
            $query = "SELECT * FROM " . $this->transaction_table;

            $result = $this->conn->query($query);

            $transactions = [];
            while($row = $result->fetch_assoc()) {
                $row['Payment_Date'] = $this->formatDate1($row['Payment_Date']);
                $transactions[] = $row;
            }

            return $this->formatResponse(true, $transactions);
        } catch (Exception $e) {
            return $this->formatResponse(false, null, $e->getMessage());
        }

        return $transactions;
    }

    //use for edit button in the trabsaction page
    public function getTransactionsById($id) {
        $query = "SELECT * FROM " . $this->transaction_table . " WHERE TransactionIS = ?";
        $stmt  = $this->conn->prepare($query);
        $stmt->bind_param('id', $id);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }
    
}