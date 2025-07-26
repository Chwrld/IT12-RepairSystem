<?php

class Service_report {
    public function __construct(
        public string $customer_fullname = '',
        public string $appliance_name = '',
        public ?DateTime $date_in = null,
        public string $status = '',
        public string $dealer = '',
        public ?DateTime $DOP = null,
        public ?DateTime $date_pulled_out = null,
        public string $findings = '',
        public string $remarks = '',
        public array $location = ['shop', 'field', 'out_wty']
    ) {
        $this->validate();
    }

    private function validate() {
         if(empty($this->location)) {
            throw new InvalidArgumentException("At least one location type must be selected");
        }

        $requiredFields = [
            'customer_fullname' => $this->customer_fullname,
            'appliance_name' => $this->appliance_name,
            'date_in' => $this->date_in,
            'status' => $this->status,
            //'dealer' => $this->dealer,
            'dop' => $this->DOP,
            //'date_pulled_out' => $this->date_pulled_out,
            //'findings' => $this->findings,
            //'remarks' => $this->remarks
        ];

        foreach ($requiredFields as $field => $value) {
            if(empty($value)) {
                throw new InvalidArgumentException("Missing required fields: $field");
            }
        }

        $this->customer_fullname = htmlspecialchars($this->customer_fullname, ENT_QUOTES, 'UTF-8');
        $this->appliance_name = htmlspecialchars($this->appliance_name, ENT_QUOTES, 'UTF-8');
        $this->findings = htmlspecialchars($this->findings, ENT_QUOTES, 'UTF-8');
        $this->remarks = htmlspecialchars($this->remarks, ENT_QUOTES, 'UTF-8');
    }

    public function update($data) {
        foreach($data as $key => $value) {
            if(property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
        $this->validate();
    }
}

class Service_detail {
    public function __construct(
        public array $service_type = ['installation', 'repair', 'cleaning', 'checkup'],
        public ?DateTime $date_repaired = null,
        public ?DateTime $date_delivered = null,
        public string $complaint = '',
        public float $labor = 0.00,
        public float $pullout_delivery = 0.00,
        public float $parts_TotalCharge = 0.00,
        public float $total_amount = 0.00,
        public string $receptionist = '',
        public string $manager = '',
        public string $technician = '',
        public string $released_by = '',
        public ?DateTime $date_in = null
    ) {
        $this->validateBasic();
    }

    private function validateBasic() {
        if(empty($this->service_type)) {
            throw new InvalidArgumentException("At least one service type must be selected");
        }

        if($this->labor < 0 || $this->pullout_delivery < 0 || $this->parts_TotalCharge < 0 || $this->total_amount < 0) {
            throw new InvalidArgumentException("Financial values cannot be negative");
        }

        $calculatedTotal = $this->labor + $this->pullout_delivery + $this->parts_TotalCharge;
        if(abs($this->total_amount - $calculatedTotal) > 0.01) {
            throw new InvalidArgumentException(
                "Total amount ($this->total_amount) does not match the sum of labor ($this->labor), " .
                "pullout delivery ($this->pullout_delivery) and total amount for parts ($this->parts_TotalCharge)"
            );
        }

        $this->complaint = htmlspecialchars($this->complaint, ENT_QUOTES, 'UTF-8');
        $this->receptionist = htmlspecialchars($this->receptionist, ENT_QUOTES, 'UTF-8');
        $this->manager = htmlspecialchars($this->manager, ENT_QUOTES, 'UTF-8');
        $this->technician = htmlspecialchars($this->technician, ENT_QUOTES, 'UTF-8');
        $this->released_by = htmlspecialchars($this->released_by, ENT_QUOTES, 'UTF-8');
    }

    private function validate() {
        $this->validateBasic();

        if($this->date_in) {
            if($this->date_repaired && $this->date_repaired < $this->date_in) {
                throw new InvalidArgumentException("Date repaired must be after Date in");
            }

            if($this->date_delivered && $this->date_repaired && $this->date_delivered < $this->date_repaired) {
                throw new InvalidArgumentException("Date delivered must be after Date repaired");
            }
        }
      
    }

    public function update($data) {
        foreach($data as $key => $value) {
            if(property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
        $this->validate();
    } 
}

class Parts_used {
    public function __construct(
        public array $parts = []
    ) {
        $this->validate();
    }

    public function addPart(string $part_name, int $parts_quantity, float $parts_unitPrice) {
        $this->parts[] = [
            'part_name' => $part_name,
            'part_quantity' => $parts_quantity,
            'parts_unitPrice' => $parts_unitPrice,
            'parts_total' => $parts_quantity * $parts_unitPrice
        ];
        $this->validate();
    }

    private function validate() {
        foreach($this->parts as $part) {
            if(empty($part['part_name'])) {
                throw new InvalidArgumentException("Part name cannot be empty");
            }
            
            if($part['part_quantity'] < 0) {
                throw new InvalidArgumentException("Parts quantity cannot be negative");
            }
            
            if($part['parts_unitPrice'] < 0) {
                throw new InvalidArgumentException("Unit price cannot be negative");
            }

            if($part['parts_total'] < 0) {
                throw new InvalidArgumentException("Total amount cannot be negative");
            }

            $calculatedTotal = $part['part_quantity'] * $part['parts_unitPrice'];
            if (abs($part['parts_total'] - $calculatedTotal) > 0.01) {
                throw new InvalidArgumentException(
                    "Total amount ({$part['parts_total']}) doesn't match calculated amount ($calculatedTotal)"
                );
            }

        }
    }

    public function update(array $data) {
        foreach($data as $key => $value) {
            if ($key === 'parts' && is_array($value)) {
                $this->parts = $value;
            }
        }
        $this->validate();
    } 
}



class ServiceHandler {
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

    public function createCompleteServiceReport(Service_report $report, Service_detail $detail, Parts_used $partsUsed) {

        $this->conn->begin_transaction();

        try {
            
            $reportId = $this->createServiceReport($report);

            $this->createServiceDetails($reportId, $detail);

            $this->createPartsUsed($reportId, $partsUsed);

            if(!$this->conn->commit()) {
                throw new RuntimeException("Commit failed");
            }
            return $this->formatResponse(true, $reportId, 'Service report created successfully');
                                                                            
        } catch(Exception $e) {
            $this->conn->rollback();
            error_log("ServiceHandler Error: " . $e->getMessage());
            return $this->formatResponse(false, null, 'Create Failed: ' . $e->getMessage());
        }
    }

        private function createServiceReport(Service_report $report) {
            if($report->date_pulled_out && $report->date_pulled_out < $report->date_in) {
                throw new InvalidArgumentException("Pull out date cannot be before date in");
            }

            $stmt = $this->conn->prepare("
                INSERT INTO {$this->servicereport_table} 
                (CustomerName, ApplianceName, Date_In, Status, Dealer, DOP, Date_pulled_out, Findings, Remarks, Location)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $locationJson = json_encode($report->location);

            $stmt->bind_param(
                "ssssssssss",
                $report->customer_fullname,
                $report->appliance_name,
                $report->date_in ? $report->date_in->format('Y-m-d') : null,
                $report->status,
                $report->dealer ? $report->dealer: null,
                $report->DOP ? $report->DOP->format('Y-m-d') : null,
                $report->date_pulled_out ? $report->date_pulled_out->format('Y-m-d') : null,
                $report->findings ? $report->findings : null,
                $report->remarks ? $report->remarks : null,
                $locationJson
            );

            if(!$stmt->execute()) {
                throw new RuntimeException("Failed to create service report: " . $stmt->error);
            }

            return $this->conn->insert_id;
        }

        private function createServiceDetails($reportId, Service_detail $detail) {
            $checkStmt = $this->conn->prepare("SELECT 1 FROM {$this->servicereport_table} WHERE ReportID = ?");
            $checkStmt->bind_param("i", $reportId);
            $checkStmt->execute();
            if(!$checkStmt->get_result()->fetch_assoc()) {
                throw new RuntimeException("Report does not exists");
            }

            $report = $this->getById($reportId);
            if(!$report['success']) {
                throw new RuntimeException("Failed to get report for date validation");
            }

            $dateIn = DateTime::createFromFormat('Y-m-d', $report['data']['Date_In']);

            $detail->date_in = $dateIn;

            $stmt = $this->conn->prepare("
                INSERT INTO {$this->servicedetail_table} 
                (ReportID, Service_Types, Date_Repaired, Date_Delivered, Complaint, Labor, PullOut_Delivery,
                parts_TotalCharge, Total_Amount, Receptionist, Manager, Technician, Released_By)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            "); 
            $serviceTypesJson = json_encode($detail->service_type);

            $stmt->bind_param(
                "issssddddssss",
                $reportId,
                $serviceTypesJson,
                $detail->date_repaired ? $detail->date_repaired->format('Y-m-d') : null,
                $detail->date_delivered ? $detail->date_delivered->format('Y-m-d') : null,
                $detail->complaint ? $detail->complaint : null,
                $detail->labor ? $detail->labor : null,
                $detail->pullout_delivery ? $detail->pullout_delivery : null,
                $detail->parts_TotalCharge ? $detail->parts_TotalCharge : null,
                $detail->total_amount ? $detail->total_amount : null,
                $detail->receptionist ? $detail->receptionist : null,
                $detail->manager ? $detail->manager : null,
                $detail->technician ? $detail->technician : null,
                $detail->released_by ? $detail->released_by : null
            );

            if(!$stmt->execute()) {
                throw new RuntimeException("Failed to create service detail: " . $stmt->error);
            }
            
        }

        private function createPartsUsed($reportId, Parts_used $partsUsed) {  
            foreach($partsUsed->parts as $part) {
                $stmt = $this->conn->prepare("
                    INSERT INTO {$this->partsused_table}
                    (ReportID, Part_Name, Quantity, Unit_Price, Parts_Total)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->bind_param(
                    "isidd",
                    $reportId,
                    $part['part_name'] ? $part['part_name'] : null, 
                    $part['part_quantity'] ? $part['part_quantity'] : null,
                    $part['parts_unitPrice'] ? $part['parts_unitPrice'] : null,
                    $part['parts_total'] ?  $part['parts_total'] : null
                );

                if(!$stmt->execute()) {
                    throw new RuntimeException("Failed to create parts used record: " . $stmt->error);
                }
            }  
            
        }


    public function getById($id) {
       try {
            $stmt = $this->conn->prepare("
                SELECT sr.*,
                sd.Service_Types,
                sd.Date_Repaired, sd.Date_Delivered, sd.Complaint,
                sd.Labor, sd.PullOut_Delivery, sd.parts_TotalCharge,
                sd.Total_Amount, sd.Receptionist, sd.Manager, sd.Technician, sd.Released_By,
                GROUP_CONCAT(CONCAT(pu.Part_Name, ' (', pu.Quantity, ')') SEPARATOR ', ') as parts_used
                FROM {$this->servicereport_table} sr 
                LEFT JOIN {$this->servicedetail_table} sd ON sr.ReportID = sd.ReportID
                LEFT JOIN {$this->partsused_table} pu ON sr.ReportID = pu.ReportID
                WHERE sr.ReportID = ?
                GROUP BY sr.ReportID
                LIMIT 1
            ");

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_assoc();

            if(!$data) {
                return $this->formatResponse(false, null, 'Report not found');
            }

            if(!empty($data['location'])) {
                $data['location'] = json_decode($data['location'], true);
            }

            if(!empty($data['service_types'])) {
                $data['service_types'] = json_decode($data['service_types'], true);
            }

            return $this->formatResponse(true, $data);
       } catch(Exception $e) {
            return $this->formatResponse(false, null, 'Failed to retrieve report: ' . $e->getMessage());
       }
    }
    
    
    public function getAll($limit = 100, $offset = 0) {
        try {
            $stmt = $this->conn->prepare("
                SELECT sr.*, 
                sd.Service_Types, sd. Total_Amount
                FROM {$this->servicereport_table} sr 
                LEFT JOIN {$this->servicedetail_table} sd ON sr.ReportID = sd.ReportID
                ORDER BY sr.Date_In DESC
                LIMIT ? OFFSET ?
            ");

            $stmt->bind_param("ii", $limit, $offset);
            $stmt->execute();
            $result = $stmt->get_result();

            $reports = [];
            while($row = $result->fetch_assoc()) {
                if(!empty($row['Service_Types'])) {
                    $row['Service_Types'] = json_decode($row['Service_Types'], true);
                }
                $reports[] = $row;
            }

            return $this->formatResponse(true, $reports);
        } catch(Exception $e) {
            return $this->formatResponse(false, null, 'Failed to retrieve reports: ' . $e->getMessage());
        }
    }


    public function updateReport($id, Service_report $report) {
        try {

            $stmt = $this->conn->prepare("
                UPDATE {$this->servicereport_table}
                SET CustomerName = ?, ApplianceName = ?, Date_In = ?, Status = ?,
                Dealer = ?, DOP = ?, Date_pulled_out = ?, Findings = ?, Remarks = ?, Location = ?
                WHERE ReportID = ?
            ");

            $locationJson = json_encode($report->location);

            $stmt->bind_param(
                "ssssssssssi",
                $report->customer_fullname ? $report->customer_fullname : null,
                $report->appliance_name ? $report->appliance_name : null,
                $report->date_in ? $report->date_in->format('Y-m-d') : null,
                $report->status ? $report->status : null,
                $report->dealer ? $report->dealer : null,
                $report->DOP ? $report->DOP->format('Y-m-d') : null,
                $report->date_pulled_out ? $report->date_pulled_out->format('Y-m-d') : null,
                $report->findings ? $report->findings : null,
                $report->remarks ? $report->remarks : null,
                $locationJson,
                $id
            );
            if(!$stmt->execute()) {
                    return $this->formatResponse(false, null, $stmt->error);
            }
            return $this->formatResponse(true, null, 'Report updated successfully');

        } catch(Exception $e) {
            return $this->formatResponse(false, null, 'Failed to update reports: ' . $e->getMessage());
        }
    
       
    }
    

    public function updateDetails($reportId, Service_detail $detail) {
        $this->conn->begin_transaction();
        
        try {
            $report = $this->getById($reportId);
            if(!$report['success']) {
                throw new RuntimeException("Failed to get report for date validation");
            }

            $dateIn = DateTime::createFromFormat('Y-m-d', $report['data']['Date_In']);

            $detail->date_in = $dateIn;

            //delete existing details
            $stmt = $this->conn->prepare("
                DELETE FROM {$this->servicedetail_table} WHERE ReportID = ? 
            ");
            $stmt->bind_param("i", $reportId);
            $stmt->execute();

            //insert update details
            $stmt = $this->conn->prepare("
                INSERT INTO {$this->servicedetail_table} 
                (ReportID, Service_Types, Date_Repaired, Date_Delivered, Complaint, Labor,
                PullOut_Delivery, parts_TotalCharge, Total_Amount, Receptionist, Manager, Technician, Released_By)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $serviceTypesJson = json_encode($detail->service_type);

            $dateRepaired = $detail->date_repaired ? $detail->date_repaired->format('Y-m-d') : null;
            $dateDelivered = $detail->date_delivered ? $detail->date_delivered->format('Y-m-d') : null;

            $stmt->bind_param(
                "issssddddssss",
                $reportId,
                $serviceTypesJson,
                $dateRepaired,
                $dateDelivered,
                $detail->complaint ? $detail->complaint : null,
                $detail->labor ? $detail->labor : null,
                $detail->pullout_delivery ? $detail->pullout_delivery : null,
                $detail->parts_TotalCharge ? $detail->parts_TotalCharge : null,
                $detail->total_amount ? $detail->total_amount : null,
                $detail->receptionist ? $detail->receptionist : null,
                $detail->manager ? $detail->manager : null,
                $detail->technician ? $detail->technician : null,
                $detail->released_by ? $detail->released_by : null
            );
            if(!$stmt->execute()) {
                throw new RuntimeException("Failed to insert service detail: " . $stmt->error);
            }
            

            $this->conn->commit();
            return $this->formatResponse(true, null, "Service detail updated successfully");

        } catch(Exception $e) {
            $this->conn->rollback();
            return $this->formatResponse(false, null, 'Failed to update details: ' . $e->getMessage());
        } 
    }


    public function updatePartsUsed($reportId, Parts_used $partsUsed) {
        $this->conn->begin_transaction();

        try {
            $stmt = $this->conn->prepare("
                DELETE FROM {$this->partsused_table} WHERE ReportID = ?
            ");
            $stmt->bind_param("i", $reportId);
            $stmt->execute();

            foreach($partsUsed->parts as $part) {
                $stmt = $this->conn->prepare("
                    INSERT INTO {$this->partsused_table} 
                    (ReportID, Part_Name, Quantity, Unit_Price, Parts_Total)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->bind_param(
                    "isidd",
                    $reportId,
                    $part['part_name'] ? $part['part_name'] : null, 
                    $part['part_quantity'] ? $part['part_quantity'] : null,
                    $part['parts_unitPrice'] ? $part['parts_unitPrice'] : null,
                    $part['parts_total'] ?  $part['parts_total'] : null
                );
                
                if(!$stmt->execute()) {
                    throw new RuntimeException("Failed to update parts used record: " . $stmt->error);
                }
            }

            $this->conn->commit();
            return $this->formatResponse(true, null, "Parts used updated successfully");

        } catch(Exception $e) {
            $this->conn->rollback();
            return $this->formatResponse(false, null, 'Failed to update details: ' . $e->getMessage());
        }
    }


    public function delete($id) {
        $this->conn->begin_transaction();

        try {
            //delete parts used first
            $stmt =$this->conn->prepare("
                DELETE FROM {$this->partsused_table} WHERE ReportID = ?
            ");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            //delete service details
            $stmt = $this->conn->prepare("
                DELETE FROM {$this->servicedetail_table} WHERE ReportID = ?
            ");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            //delete service report 
            $stmt = $this->conn->prepare("
                DELETE FROM {$this->servicereport_table} WHERE ReportID = ?
            ");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $this->conn->commit();
            return $this->formatResponse(true, null, 'Service Report deleted successfully');

        } catch(Exception $e) {
            $this->conn->rollback();
            return $this->formatResponse(false, null, 'Failed to delete service report: ' . $e->getMessage());
        }
    }

}