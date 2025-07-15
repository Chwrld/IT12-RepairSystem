<?php

class ServiceHandler {
    private $conn;
    private $servicereport_table = "servicereport";
    private $servicedetail_table = "servicedetail";
    private $parts_table = "parts";
    private $partsused_table = "partsused";


    public function __construct($db) {
        $this->conn = $db;
    }


    private function formatResponse($success, $data = null, $message = '') {
        return [
            'success' => $success,
            'data' => $data,
            'message' => $message ?: ($success ? 'Operation successful' : 'Operation failed')
        ];
    }


    private function formatDate($date, $format = "Y-m-d") {
        if(empty($date)) return '';
        $datestamp = strtotime($date);
        return date($format, $datestamp);
    }


    private function customerExists($customerId) {
        $stmt = $this->conn->prepare("SELECT CustomerID FROM customer WHERE CustomerID = ?");
        $stmt->bind_param('i', $customerId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }


    private function applianceExists($applianceId) {
        $stmt = $this->conn->prepare("SELECT ApplianceID FROM appliances WHERE ApplianceID = ?");
        $stmt->bind_param('i', $applianceId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }


    private function staffExists($staffId) {
        $stmt = $this->conn->prepare("SELECT StaffID FROM staff WHERE StaffID = ?");
        $stmt->bind_param('i', $staffId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    private function partExists($partId) {
        $stmt = $this->conn->prepare("SELECT PartID FROM parts WHERE PartID = ?");
        $stmt->bind_param('i', $partId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
    

    public function getAllServices() {
        try {
            $query = "SELECT sr.*,
                    CONCAT(c.First_name, ' ', c.Last_name) as CustomerName,
                    a.Part_No as ApplianceName,
                    GROUP_CONCAT(DISTINCT sd.Service_Type) as service_types,
                    SUM(pu.Parts_Total) as parts_total 
                    FROM " . $this->servicereport_table . " sr 
                    JOIN customer c ON sr.CustomerID = c.CustomerID 
                    JOIN appliances a ON sr.ApplianceID = a.ApplianceID 
                    LEFT JOIN " . $this->servicedetail_table . " sd 
                    ON sr.ReportID = sd.ReportID 
                    LEFT JOIN " . $this->partsused_table . " pu 
                    ON sd.ServiceDetailID = pu.ServiceDetailID 
                    GROUP BY sr.ReportID
                    ORDER BY sr.Date_In DESC"; 

            $result = $this->conn->query($query);

            if(!$result) {
                throw new Exception("Query failed: " . $this->conn->error);
            }

            $services = [];
            while($row = $result->fetch_assoc()) {
                $row['Date_In'] = $this->formatDate($row['Date_In'], "m/d/Y");
                $row['Date_pulled_out'] = $this->formatDate($row['Date_pulled_out'], "m/d/Y");
                $services[] = $row;
            }
            return $this->formatResponse(true, $services);
        } catch(Exception $e) {
            error_log("getAllServices Error: " . $e->getMessage());
            return $this->formatResponse(false, null, $e->getMessage());
        }
    }

    public function getServicesById($id) {
        try {
            //get main report info with customer and appliance details
            $query = "SELECT sr.*,
                        CONCAT(c.First_name, ' ', c.Last_name) as CustomerName,
                        a.Part_No as ApplianceName,
                        a.Category
                        FROM " . $this->servicereport_table . " sr 
                        JOIN customer c ON sr.CustomerID = c.CustomerID 
                        JOIN appliances a ON sr.ApplianceID = a.ApplianceID
                        WHERE sr.ReportID = ?";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $service = $stmt->get_result()->fetch_assoc();

            if(!$service) {
                return $this->formatResponse(false, null, 'Service not found');
            }

            //get service details
            $detailQuery = "SELECT * FROM " . $this->servicedetail_table . " WHERE ReportID = ?";
            $detailStmt = $this->conn->prepare($detailQuery);
            $detailStmt->bind_param('i', $id);
            $detailStmt->execute();
            $serviceDetails = $detailStmt->get_result()->fetch_all(MYSQLI_ASSOC);

            //get parts used
            $partsQuery = "SELECT pu.*, p.Part_no FROM " . $this->partsused_table . " pu 
                            JOIN " . $this->parts_table . " p ON pu.PartID = p.PartID 
                            WHERE pu.ServiceDetailID IN ( 
                            SELECT ServiceDetailID FROM " . $this->servicedetail_table . " WHERE ReportID = ?)";
            
            $partsStmt = $this->conn->prepare($partsQuery);
            $partsStmt->bind_param('i', $id);
            $partsStmt->execute();
            $partsUsed = $partsStmt->get_result()->fetch_all(MYSQLI_ASSOC);

            //check service types
            $service['installation'] = false;
            $service['repair'] = false;
            $service['cleaning'] = false;
            $service['checkup'] = false;

                foreach($serviceDetails as $detail) {
                    if($detail['Service_Type'] === 'Installation') $service['installation'] = true;
                    if($detail['Service_Type'] === 'Repair') $service['repair'] = true;
                    if($detail['Service_Type'] === 'Cleaning') $service['cleaning'] = true;
                    if($detail['Service_Type'] === 'Check-Up') $service['checkup'] = true;
                }

            $service['service_details'] = $serviceDetails;
            $service['parts_used'] = $partsUsed;
            $service['Date_In'] = $this->formatDate($service['Date_In'], "m/d/Y");
            $service['Date_pulled_out'] = $this->formatDate($service['Date_pulled_out'], "m/d/Y");
            $service['Date_Repaired'] = $this->formatDate($service['Date_Repaired'], "m/d/Y");
            $service['Date_Delivered'] = $this->formatDate($service['Date_Delivered'], "m/d/Y");
            
            return $this->formatResponse(true, $service);
        } catch(Exception $e) {
            return $this->formatResponse(false, null, $e->getMessage());
        }
    }


    public function createServiceReport($data) {
        $this->conn->begin_transaction();
        try {
            $requiredFields =  ['customer_id', 'appliance_id', 'date_in', 'status'];
            foreach($requiredFields as $field) {
                if(empty($data[$field])) {
                    throw new Exception("Missing requied field: $field");
                }
            }

            $data['date_in'] = $this->formatDate($data['date_in'] ?? '');
            $data['date_pulled_out'] = $this->formatDate($data['date_pulled_out'] ?? '');
            $data['date_repaired'] = $this->formatDate($data['date_repaired'] ?? '');
            $data['date_delivered'] = $this->formatDate($data['date_delivered'] ?? '');

            //insert main report
            $reportQuery = "INSERT INTO " . $this->servicereport_table . 
                            "(CustomerID, ApplianceID, Date_In, Status, Dealer, Date_pulled_out, Location, Complaint, Total_Cost, Date_Repaired, Date_Delivered, Findings)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $reportStmt = $this->conn->prepare($reportQuery);
            $reportStmt->bind_param(
                'iisssssssss',
                $data['customer_id'],
                $data['appliance_id'],
                $this->formatDate($data['date_in']),
                $data['status'],
                $data['dealer'] ?? null,
                $this->formatDate($data['date_pulled_out'] ?? null),
                $data['location'] ?? 'Shop',
                $data['complaint'] ?? null,
                $data['total_cost'] ?? 0,
                $this->formatDate($data['date_repaired'] ?? null),
                $this->formatDate($data['date_delivered'] ?? null),
                $data['findings'] ?? null
            );

            if(!$reportStmt->execute()) {
                throw new Exception("Failed to create service report: " . $reportStmt->error);
            }

            $reportId = $this->conn->insert_id;

            //insert service ddetails and handle parts
            $serviceTypes = [];
            if(!empty($data['installation'])) $serviceTypes[] = 'Installation';
            if(!empty($data['repair'])) $serviceTypes[] = 'Repair';
            if(!empty($data['cleaning'])) $serviceTypes[] = 'Cleaning';
            if(!empty($data['checkup'])) $serviceTypes[] = "Check-Up";

            foreach($serviceTypes as $type) {
                $laborCost = 1.00; //service price

                $detailQuery = "INSERT INTO " . $this->servicedetail_table . " 
                                (ReportID, StaffID, Service_Type, Labor_Cost) 
                                VALUES (?, ?, ?, ?)";

                $detailStmt = $this->conn->prepare($detailQuery);
                $detailStmt->bind_param(
                    'iisd',
                    $reportId,
                    $data['staff_id'] ?? null,
                    $type,
                    $laborCost
                );

                if(!$detailStmt->execute()) {
                    throw new Exception("Failed to add service detail: " . $detailStmt->error);
                }

                 //only add parts for repair services
                    if($type === 'Repair' && !empty($data['parts_used'])) {
                        $serviceDetailID = $this->conn->insert_id;

                        foreach($data['parts_used'] as $part) {
                            if(!$this->partExists($part['part_id'])) {
                                throw new Exception("Part iD {$part['part_id']} does not exists");
                            }

                            $partsTotal = $part['quantity'] * $part['price'];

                            $partsQuery = "INSERT INTO " . $this->partsused_table . " 
                                            (ServiceDetailID, PartID, Quantity, Parts_Total) 
                                            VALUES (?, ?, ?, ?)";
                                            
                            $partsStmt = $this->conn->prepare($partsQuery);
                            $partsStmt->bind_param(
                                'iiid', 
                                $serviceDetailID,
                                $part['part_id'],
                                $part['quantity'],
                                $partsTotal
                            );

                            if(!$partsStmt->execute()) {
                                throw new Exception("Failed to add parts used: " . $partsStmt->error);
                            }

                            $checkStock = $this->conn->prepare("SELECT Quantity_Stock FROM parts WHERE PartID = ?");
                            $checkStock->bind_param('i', $part['part_id']);
                            $checkStock->execute();
                            $stock = $checkStock->get_result()->fetch_assoc();

                            if($stock['Quantity_Stock'] < $part['quantity']) {
                                throw new Exception("Insufficient stock for part ID {$part['part_id']}");
                            }

                            //update inventory
                            $updateQuery = "UPDATE " . $this->parts_table . " 
                                            SET  Quantity_Stock = Quantity_Stock - ? 
                                            WHERE PartID = ?";

                                $updateStmt = $this->conn->prepare($updateQuery);
                                $updateStmt->bind_param('ii', $part['quantity'], $part['part_id']);

                                if(!$updateStmt->execute()) {
                                    throw new Exception("Failed to update parts inventory: " . $updateStmt->error);
                                }
                        }
                    }
            }
            $this->conn->commit();
            return $this->formatResponse(true, ['report_id' => $reportId], 'Service created successfully');
        } catch(Exception $e) {
            $this->conn->rollback();
            error_log("ServiceHandler Error: " . $e->getMessage());
            return $this->formatResponse(false, null, 'Create Failed: ' . $e->getMessage());
        }
    }


    public function updateServiceReport($id, $data) {
        $this->conn->begin_transaction();
        
        try {
            if(empty($id) || !is_numeric($id)) {
                throw new Exception('Invalid report ID');
            }

            if(empty($data['status'])) {
                throw new Exception('Status is required');
            }

            //validate report exists
            $checkQuery = "SELECT ReportID FROM " . $this->servicereport_table . " WHERE ReportID = ?";
                $checkStmt = $this->conn->prepare($checkQuery);
                $checkStmt->bind_param('i', $id);
                $checkStmt->execute();

                if($checkStmt->get_result()->num_rows === 0) {
                    throw new Exception('Service report not found');
                }
            
            //update main report
            $query = "UPDATE " . $this->servicereport_table . " SET 
                        Status = ?,
                        Date_Repaired = ?,
                        Date_Delivered = ?,
                        Total_Cost = ?,
                        Findings = ?
                        WHERE ReportID = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param(
                'ssssdi',
                $data['status'],
                $this->formatDate($data['date_repaired'] ?? null),
                $this->formatDate($data['date_delivered'] ?? null),
                $data['total_cost'] ?? 0,
                $data['findings'] ?? null,
                $id
            );

            if(!$stmt->execute()) {
                throw new Exception("Failed to update service report: " . $stmt->error);
            }
            $this->conn->commit();
            return $this->formatResponse(true, null, 'Service report updated successfully');
        } catch(Exception $e) {
            $this->conn->rollback();
            error_log("updateServiceReport Error: " . $e->getMessage());
            return $this->formatResponse(false, null, $e->getMessage());
        }
    }


    public function deleteServiceReport($id) {
        $this->conn->begin_transaction();
        
        try {
            //verify if report exists in the database
            $checkQuery = "SELECT ReportID FROM servicereport WHERE ReportID = ?";
            $stmt = $this->conn->prepare($checkQuery);
            $stmt->bind_param('i', $id);
            $stmt->execute();
            
            if($stmt->get_result()->num_rows === 0) {
                throw new Exception('Report not found');
            }

            //get parts used to restore inventory
            $partsQuery = "SELECT pu.PartID, pu.Quantity 
                            FROM " . $this->partsused_table . " pu 
                            JOIN " . $this->servicedetail_table . " sd  
                            ON pu.ServiceDetailID = sd.ServiceDetailID 
                            WHERE sd.ReportID = ?";
                            
                $partsStmt = $this->conn->prepare($partsQuery);
                $partsStmt->bind_param('i', $id);
                $partsStmt->execute();
                $partsResult = $partsStmt->get_result();

            while($part = $partsResult->fetch_assoc()) {
                $updateQuery = "UPDATE " . $this->parts_table . " 
                            SET Quantity_Stock = Quantity_Stock + ? 
                            WHERE PartID = ?"; 

                $updateStmt = $this->conn->prepare($updateQuery);
                $updateStmt->bind_param('ii', $part['Quantity'], $part['PartID']);

                if(!$updateStmt->execute()) {
                    throw new Exception("Failed to restore parts inventory");
                }
            }

            //delete parts used 
            $deletePartsQuery = "DELETE pu FROM " . $this->partsused_table . " pu 
                            JOIN " . $this->servicedetail_table . " sd ON pu.ServiceDetailID = sd.ServiceDetailID 
                            WHERE sd.ReportID = ?";
            $deletePartsStmt = $this->conn->prepare($deletePartsQuery);
            $deletePartsStmt->bind_param('i', $id);

            if(!$deletePartsStmt->execute()) {
                throw new Exception("Failed to delete parts used records");
            }

            //delete service details
            $deleteDetailsQuery = "DELETE FROM " . $this->servicedetail_table . " WHERE ReportID = ?";
            $deleteDetailsStmt = $this->conn->prepare($deleteDetailsQuery);
            $deleteDetailsStmt->bind_param('i', $id);
            if(!$deleteDetailsStmt->execute()) {
                throw new Exception("Failed to delete service details: " . $deleteDetailsStmt->error);
            }
            
            //delete main report
            $deleteReportQuery = "DELETE FROM " . $this->servicereport_table . " WHERE ReportID = ?";
            $deleteReportStmt = $this->conn->prepare($deleteReportQuery);
            $deleteReportStmt->bind_param('i', $id);

            if($deleteReportStmt->execute()) {
                $this->conn->commit();
                return $this->formatResponse(true, null, 'Service report deleted successfully');
            }
            
            $this->conn->commit();
            return $this->formatResponse(true, null, 'Report deleted successfully');
        } catch(Exception $e) {
            $this->conn->rollback();
            error_log("deleteServiceReport Error: " . $e->getMessage());
            return $this->formatResponse(false, null, $e->getMessage());
        }
    }

     public function getPartsUsedByReport($reportId) {
            try {
                $query = "SELECT pu.*, p.Part_No, p.Price 
                            FROM " . $this->partsused_table . " pu 
                            JOIN " . $this->parts_table . " p ON pu.PartID = p.PartID 
                            JOIN " . $this->servicedetail_table . " sd ON pu.ServiceDetailID = sd.ServiceDetailID 
                            WHERE sd.ReportID = ?";

                $stmt = $this->conn->prepare($query);
                $stmt->bind_param('i', $reportId);
                $stmt->execute();

                $parts = [];
                $result = $stmt->get_result();
                while($row = $result->fetch_assoc()) {
                    $parts[] = $row;
                }
                return $this->formatResponse(true, $parts);
            } catch(Exception $e) {
                return $this->formatResponse(false, null, $e->getMessage());
            }
        }
}