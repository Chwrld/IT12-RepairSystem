<?php

class TransactionHandler
{
    private $conn;
    private $transaction_table = "transaction";

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getTotalAmount()
    {
        try {
            $query = "SELECT COALESCE(SUM(amount), 0) as total FROM transactions";
            $result = $this->conn->query($query);
            if ($result) {
                $row = $result->fetch_assoc();
                return floatval($row['total']);
            }
            return 0;
        } catch (Exception $e) {
            error_log('Error getting total amount: ' . $e->getMessage());
            return 0;
        }
    }

    public function getTotalServices()
    {
        try {
            $query = "SELECT COUNT(*) as total FROM service_reports";
            $result = $this->conn->query($query);
            if ($result) {
                $row = $result->fetch_assoc();
                return intval($row['total']);
            }
            return 0;
        } catch (Exception $e) {
            error_log('Error getting total services: ' . $e->getMessage());
            return 0;
        }
    }

    public function getMonthlyTransactions($limit = 6)
    {
        try {
            $query = "SELECT 
                        DATE_FORMAT(date_created, '%Y-%m') as month,
                        COUNT(*) as transaction_count,
                        COALESCE(SUM(amount), 0) as total_amount
                    FROM transactions
                    GROUP BY DATE_FORMAT(date_created, '%Y-%m')
                    ORDER BY month DESC
                    LIMIT ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            $result = $stmt->get_result();

            $monthlyData = [];
            while ($row = $result->fetch_assoc()) {
                $monthlyData[] = $row;
            }

            return array_reverse($monthlyData); // Return in chronological order
        } catch (Exception $e) {
            error_log('Error getting monthly transactions: ' . $e->getMessage());
            return [];
        }
    }

    public function getServiceTypeBreakdown()
    {
        try {
            $query = "SELECT 
                        service_type,
                        COUNT(*) as count
                    FROM service_reports
                    GROUP BY service_type
                    ORDER BY count DESC
                    LIMIT 5";

            $result = $this->conn->query($query);
            $breakdown = [];
            while ($row = $result->fetch_assoc()) {
                $breakdown[] = $row;
            }

            return $breakdown;
        } catch (Exception $e) {
            error_log('Error getting service breakdown: ' . $e->getMessage());
            return [];
        }
    }

    public function getRecentActivities($limit = 5)
    {
        try {
            $query = "SELECT 
                        sr.ReportID,
                        sr.Date_In,
                        sr.Status,
                        sr.CustomerName,
                        sr.ApplianceName,
                        sd.Service_Types,
                        COALESCE(sd.Total_Amount, 0) as Amount,
                        sd.Technician
                    FROM servicereport sr
                    LEFT JOIN servicedetail sd ON sr.ReportID = sd.ReportID
                    ORDER BY sr.Date_In DESC
                    LIMIT ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            $result = $stmt->get_result();

            $activities = [];
            while ($row = $result->fetch_assoc()) {
                $activities[] = [
                    'id' => $row['ReportID'],
                    'date_created' => $row['Date_In'],
                    'service_type' => json_decode($row['Service_Types'])[0] ?? 'N/A', // Get first service type
                    'status' => $row['Status'],
                    'customer_name' => $row['CustomerName'],
                    'appliance' => $row['ApplianceName'],
                    'technician' => $row['Technician'] ?? 'Not Assigned',
                    'amount' => floatval($row['Amount'])
                ];
            }

            return $activities;
            $query = "SELECT 
                        t.transaction_id,
                        t.date_created,
                        CONCAT(c.First_name, ' ', c.Last_name) as customer_name,
                        s.service_type,
                        t.amount,
                        s.status
                    FROM transactions t
                    JOIN customer c ON t.customer_id = c.CustomerID
                    JOIN service_reports s ON t.service_report_id = s.service_report_id
                    ORDER BY t.date_created DESC
                    LIMIT ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            $result = $stmt->get_result();

            $activities = [];
            while ($row = $result->fetch_assoc()) {
                $activities[] = $row;
            }

            return $activities;
        } catch (Exception $e) {
            error_log('Error getting recent activities: ' . $e->getMessage());
            return [];
        }
    }
}
