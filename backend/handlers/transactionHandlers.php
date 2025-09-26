<?php

class TransactionHandler {
    private $conn;
    private $servicereport_table = "servicereport";
    private $servicedetail_table = "servicedetail";
    private $partsused_table = "partsused";

    public function __construct($db) {
        if(!$db instanceof mysqli) {
            throw new InvalidArgumentException("Invalid database connection");
        }
        $this->conn = $db;
        $this->conn->autocommit(false);
    }

    private function formatResponse($success, $data = null, $message = '') {
        return [
            'success' => $success,
            'data' => $data,
            'message' => $message ?: ($success ? 'Operation successful' : 'Operation failed')
        ];
    }

    public function formatDate($datetime) {
        if(empty($datetime)) return '';
        $datestamp = strtotime($datetime);
        return date("Y-m-d", $datestamp);
    }


    public function getAll($limit = 100, $offset = 0) {
        try {
            $stmt = $this->conn->prepare("
                SELECT sr.*,
                sd.Labor, sd.Total_Amount, sd.Released_By,
                pu.Parts_Total
                FROM {$this->servicereport_table} sr
                LEFT JOIN {$this->servicedetail_table} sd ON sr.ReportID = sd.ReportID
                LEFT JOIN {$this->partsused_table} pu ON sr.ReportID = pu.ReportID 
                ORDER BY sr.Date_In DESC
                LIMIT ? OFFSET ? 
            ");

            $stmt->bind_param("ii", $limit, $offset);
            $stmt->execute();
            $result = $stmt->get_result();

            $transactions = [];
            while($row = $result->fetch_assoc()) {
                $row['DOP'] = $this->formatDate($row['DOP']);
                $transactions[] = $row;
            }

            return $this->formatResponse(true, $transactions);            
        } catch(Exception $e) {
            return $this->formatResponse(false, null, 'Failed to retrieve reports: ' . $e->getMessage());
        }
    }


    public function getById($id) {
        try {
            //service report
            $stmt = $this->conn->prepare("
                SELECT * FROM {$this->servicereport_table} WHERE ReportID = ?
            ");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $report = $stmt->get_result()->fetch_assoc();
                if(!$report) return $this->formatResponse(false, null, 'Report not found');

            //service details
            $stmt = $this->conn->prepare("
                SELECT * FROM {$this->servicedetail_table} WHERE ReportID = ?
            ");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $detail = $stmt->get_result()->fetch_assoc();

            //service parts used
            $stmt = $this->conn->prepare("
                SELECT Part_Name, Quantity, Unit_Price FROM {$this->partsused_table} WHERE ReportID = ?
            ");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $parts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

            //combine data
            $data = array_merge($report, $detail ?: []);
            $data['Parts'] = $parts ?: [];
            $data['parts'] = $data['Parts'];

            //decode JSON fields
            $data['location'] = !empty($data['location']) ? json_decode($data['location'], true) : [];
            $data['Service_Types'] = !empty($data['Service_Types']) ? json_decode($data['Sevice_Types'], true) : [];

            return $this->formatResponse(true, $data);
        } catch(Exception $e) {
            return $this->formatResponse(false, null, 'Failed to retrieve report: ' . $e->getMessage());
        }
        
    }

}
