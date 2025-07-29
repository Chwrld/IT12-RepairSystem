<?php

require __DIR__.'/../../backend/handlers/serviceHandler.php';
require __DIR__.'/../../backend/handlers/Database.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

function sendResponse($success, $data = null, $message = '', $httpCode = 200) {
    http_response_code($httpCode);
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message,
        'error' => !$success ? ($message ?: 'An error occurred') : null
    ]);
    exit;
}

$database = new Database();

$db = $database->getConnection();
if($db->connect_error) {
    sendResponse(false, null, 'Database connection failed: ' . $db->connect_error, 500);
}
$serviceHandler = new ServiceHandler($db);

$method = $_SERVER['REQUEST_METHOD'];

$input = json_decode(file_get_contents('php://input'), true);
if($method !== 'GET' && json_last_error() !== JSON_ERROR_NONE) {
    sendResponse(false, null, 'Invalid JSON input', 400);
}

$action = $_GET['action'] ?? '';

try {
    switch($action) {
        case 'getAll':
            if($method !== 'GET') {
                sendResponse(false, null, 'Method is incorrect', 405);

            }

            $limit = $_GET['limit'] ?? 100;
            $offset = $_GET['offset'] ?? 0;
            $result = $serviceHandler->getAll($limit, $offset);
            sendResponse($result['success'], $result['data'], $result['message']);

            break;

        case 'getById':
            if($method !== 'GET') {
                sendResponse(false, null, 'Method is incorrect', 405);

            }
            $id = $_GET['id'] ?? null;
            if(!$id || !is_numeric($id)) {
                sendResponse(false, null, 'Valid Report ID required', 400);
            }

            $result = $serviceHandler->getById($id);
            sendResponse($result['success'], $result['data'], $result['message']);

            break;

        case 'getServiceReports':
            $limit = $_GET['limit'] ?? 100;
            $offset = $_GET['offset'] ?? 0;
            $result = $serviceHandler->getAll($limit, $offset);
            sendResponse($result['success'], $result['data'], $result['message']);
            
            break;

        case 'create':
            $db->begin_transaction();
            try {
                if($method !== 'POST') {
                    sendResponse(false, null, 'Method is incorrect', 405);
                }

                error_log("Received input data: " . print_r($input, true));

                $required = ['customer_fullname', 'appliance_name', 'date_in', 'status', 'DOP'];
                foreach($required as $field) {
                    if(empty($input[$field])) {
                        sendResponse(false, null, "Missing required field: $field", 400);
                    }
                }

                $report = new Service_report(
                    $input['customer_fullname'],
                    $input['appliance_name'],
                    new DateTime($input['date_in']),
                    $input['status'],
                    $input['dealer'] ?? '',
                    new DateTime($input['DOP']),
                    !empty($input['date_pulled_out']) ? new DateTime($input['date_pulled_out']) : null,
                    $input['findings'] ?? '',
                    $input['remarks'] ?? '',
                    $input['location'] ?? ['shop']
                );
                error_log("Service report object created");

                $detail = new Service_detail(
                    $input['service_type'] ?? ['repair'], //default to repair if nor specified
                    (float)($input['total_serviceCharge'] ?? 0),
                    !empty($input['date_repaired']) ? new DateTime($input['date_repaired']) : null,
                    !empty($input['date_delivered']) ? new DateTime($input['date_delivered']) : null,
                    $input['complaint'] ?? '',
                    (float)($input['labor'] ?? 0),
                    (float)($input['pullout_delivery'] ?? 0),
                    (float)($input['parts_TotalCharge'] ?? 0),
                    (float)($input['total_amount'] ?? 0),
                    $input['receptionist'] ?? '',
                    $input['manager'] ?? '',
                    $input['technician'] ?? '',
                    $input['released_by'] ?? ''
                );
                error_log("Service detail object created");

                //$partsUsed = new Parts_used(['parts' => $input['parts'] ?? []]);
                $partsUsed = new Parts_used();
                if(!empty($input['parts'])) {
                    foreach($input['parts'] as $part) {
                        $partsUsed->addPart(
                            $part['part_name'],
                            (int)$part['part_quantity'],
                            (float)$part['parts_unitPrice']
                        );
                    }
                }
                
                $result = $serviceHandler->createCompleteServiceReport($report, $detail, $partsUsed);
                error_log("Create result: " . print_r($result, true));

                if(!$report || !$detail || !$partsUsed) {
                    sendResponse(false, null, 'Failed to create service objects', 400);
                }

                $db->commit();
                sendResponse($result['success'], $result['data'], $result['message'], $result['success']  ? 201 : 400);

            } catch(Exception $e) {
                $db->rollback();
                error_log("Create API Error: " . $e->getMessage());
                error_log("Stack trace: " . $e->getTraceAsString());
                sendResponse(false, null, 'Create failed: ' . $e->getMessage(), 500);
            }
            break;

        case 'update':
            $db->begin_transaction();
            try {

                if($method !== 'PUT') {
                    sendResponse(false, null, 'Method is incorrect', 405);
                }

                $id = $_GET['id'] ?? null;
                if(!$id) {
                    sendResponse(false, null, 'Report ID required', 400);
                }

                $required = ['customer_fullname', 'appliance_name', 'date_in', 'status', 'DOP'];
                foreach($required as $field) {
                    if(empty($input[$field])) {
                        $db->rollback();
                        sendResponse(false, null, "Missing required field: $field", 400);
                    }
                }

                //update service report
                $report = new Service_report(
                    $input['customer_fullname'] ?? '',
                    $input['appliance_name'] ?? '',
                    !empty($input['date_in']) ? new DateTime($input['date_in']) : new DateTime(),
                    $input['status'] ?? '',
                    $input['dealer'] ?? '',
                    !empty($input['DOP']) ? new DateTime($input['DOP']) : new DateTime(),
                    !empty($input['date_pulled_out']) ? new DateTime($input['date_pulled_out']) : null,
                    $input['findings'] ?? '',
                    $input['remarks'] ?? '',
                    $input['location'] ?? ['shop']
                );

                $result = $serviceHandler->updateReport($id, $report);
                if(!$result['success']) {
                    sendResponse(false, null, $result['message'], 400);
                }

                //update service details
                $detail = new Service_detail(
                    $input['service_type'] ?? ['repair'],
                    (float)($input['total_serviceCharge'] ?? 0),
                    !empty($input['date_repaired']) ? new DateTime($input['date_repaired']) : null,
                    !empty($input['date_delivered']) ? new DateTime($input['date_delivered']) : null,
                    $input['complaint'] ?? '',
                    (float)($input['labor'] ?? 0),
                    (float)($input['pullout_delivery'] ?? 0),
                    (float)($input['parts_TotalCharge'] ?? 0),
                    (float)($input['total_amount'] ?? 0),
                    $input['receptionist'] ?? '',
                    $input['manager'] ?? '',
                    $input['technician'] ?? '',
                    $input['released_by'] ?? ''
                );

                $result = $serviceHandler->updateDetails($id, $detail);
                if(!$result['success']) {
                    sendResponse(false, null, $result['message'], 400);
                }

                //$partsUsed = new Parts_used(['parts' => $input['parts'] ?? []]);
                $partsUsed = new Parts_used();
                if(!empty($input['parts'])) {
                    foreach($input['parts'] as $part) {
                        $partsUsed->addPart(
                            $part['part_name'],
                            (int)$part['part_quantity'],
                            (float)$part['parts_unitPrice']
                        );
                    }
                }

                $result = $serviceHandler->updatePartsUsed($id, $partsUsed);
                if(!$result['success']) {
                    sendResponse(false, null, $result['message'], 400);
                }
                
                $db->commit();
                sendResponse(true, null, 'Service report updated successfully');

            } catch(Exception $e) {
                $db->rollback();
                sendResponse(false, null, 'Update failed: ' . $e->getMessage(), 500);
            }

            break;

        case 'delete':
            if($method !== 'DELETE') {
                sendResponse(false, null, 'Method is incorrect', 405);
            }

            $id = $_GET['id'] ?? null;
            if(!$id) {
                sendResponse(false, null, 'Report ID required', 400);
            }

            $result = $serviceHandler->delete($id);
            sendResponse($result['success'], null, $result['message']);
            
            break;

        default: 
            sendResponse(false, null, 'Invalid action specified', 400);
            
            break;
    }

} catch(Exception $e) {
    error_log("API Exception: " . $e->getMessage());
    sendResponse(false, null, $e->getMessage(), 500);
}