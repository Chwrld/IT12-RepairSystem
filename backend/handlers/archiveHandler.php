<?php
class ArchiveHandler {
    private $conn;
    private $table_name = "archive_records";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function archiveRecord($table_name, $record_id, $deleted_data, $deleted_by = null, $reason = null) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (table_name, record_id, deleted_data, deleted_by, reason) 
                  VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        
        $deleted_json = json_encode($deleted_data);
        
        $stmt->bind_param("sisis", $table_name, $record_id, $deleted_json, $deleted_by, $reason);
        
        return $stmt->execute();
    }

    public function getArchivedRecords($page = 1, $itemsPerPage = 10, $search = '') {
        $offset = ($page - 1) * $itemsPerPage;
        
        $where_conditions = [];
        $params = [];
        $types = "";
        
        // Add search condition
        if (!empty($search)) {
            $where_conditions[] = "(table_name LIKE ? OR record_id LIKE ? OR reason LIKE ?)";
            $search_param = "%{$search}%";
            $params[] = $search_param;
            $params[] = $search_param;
            $params[] = $search_param;
            $types .= "sss";
        }
        
        $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
        
        // Get total count
        $count_query = "SELECT COUNT(*) as total FROM " . $this->table_name . " " . $where_clause;
        $count_stmt = $this->conn->prepare($count_query);
        
        if (!empty($params)) {
            $count_stmt->bind_param($types, ...$params);
        }
        
        $count_stmt->execute();
        $total_items = $count_stmt->get_result()->fetch_assoc()['total'];
        
        // Get paginated results
        $query = "SELECT * FROM " . $this->table_name . " " . $where_clause . " 
                  ORDER BY deleted_at DESC LIMIT ? OFFSET ?";
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($params)) {
            $all_params = array_merge($params, [$itemsPerPage, $offset]);
            $stmt->bind_param($types . "ii", ...$all_params);
        } else {
            $stmt->bind_param("ii", $itemsPerPage, $offset);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        $archives = [];
        while ($row = $result->fetch_assoc()) {
            $archives[] = [
                'id' => $row['id'],
                'table_name' => $row['table_name'],
                'record_id' => $row['record_id'],
                'deleted_data' => json_decode($row['deleted_data'], true),
                'deleted_by' => $row['deleted_by'],
                'deleted_at' => $row['deleted_at'],
                'reason' => $row['reason']
            ];
        }
        
        $total_pages = ceil($total_items / $itemsPerPage);
        
        return [
            'archives' => $archives,
            'current_page' => $page,
            'total_pages' => $total_pages,
            'total_items' => $total_items,
            'items_per_page' => $itemsPerPage
        ];
    }

    public function restoreRecord($archive_id) {
        // Get the archived record
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $archive_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $table_name = $row['table_name'];
            $deleted_data = json_decode($row['deleted_data'], true);
            
            // Restore the record to the original table
            $columns = array_keys($deleted_data);
            $placeholders = str_repeat('?,', count($columns) - 1) . '?';
            
            $restore_query = "INSERT INTO {$table_name} (" . implode(',', $columns) . ") VALUES ({$placeholders})";
            $restore_stmt = $this->conn->prepare($restore_query);
            $restore_stmt->bind_param(str_repeat('s', count($columns)), ...array_values($deleted_data));
            
            if ($restore_stmt->execute()) {
                // Delete from archive
                $delete_query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
                $delete_stmt = $this->conn->prepare($delete_query);
                $delete_stmt->bind_param("i", $archive_id);
                return $delete_stmt->execute();
            }
        }
        
        return false;
    }
}
?>
