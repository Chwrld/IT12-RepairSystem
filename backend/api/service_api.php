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
        'error' => $success ? null : ($message ?: 'An error occurred') 
    ]);
    exit;
}

$database = new Database();
$db = $database->getConnection();
$serviceHandler = new ServiceHandler($db);

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);
$action = $_GET['action'] ?? '';

try {
    switch($action) {
        
        case 'getAllServiceReports':
            $result = $serviceHandler->getAllServices();
            sendResponse($result['success'], $result['data'], $result['message']);
            break;


        case 'getServiceReport':
            $id = $_GET['id'] ?? null;
            if(!$id) sendResponse(false, null, 'Report ID required', 400);

            $result = $serviceHandler->getServicesById($id);
            sendResponse($result['success'], $result['data'], $result['message']);
            break;


        case 'createServiceReport': 
            if($method !== 'POST') sendResponse(false, null, 'Method not allowed', 405);

            //requires field validation
            $required = ['customer_id', 'appliance_id', 'date_in', 'status'];

            foreach($required as $field) {
                if(empty($input[$field])) {
                    sendResponse(false, null, "Missing required field: $field", 400 );
                }
            }

            $result = $serviceHandler->createServiceReport($input);
            sendResponse($result['success'], $result['data'], $result['message'], $result['success'] ? 201 : 400);

            break;

        
        case 'updateServiceReport':
            if($method !== 'PUT') sendResponse(false, null, 'Method not allowed', 405);

            $id = $_GET['id'] ?? null;
            if(!$id) sendResponse(false, null, "Report ID required: $id", 400);

            $required = ['status'];
            foreach($required as $field) {
                if(!isset($input[$field])) {
                    sendResponse(false, null, "Missing required field: $field", 400);
                }
            }

            $result = $serviceHandler->updateServiceReport($id, $input);
            sendResponse($result['success'], null, $result['message']);            
            break;

        
        case 'deleteServiceReport':
            if($method !== 'DELETE') sendResponse(false, null, 'Method is not allowed', 405);

            $id = $_GET['id'] ?? null;
            if(!$id) sendResponse(false, null, "Report ID is required: $id", 400);

            $result = $serviceHandler->deleteServiceReport($id);
            sendResponse($result['success'], null, $result['message']);
            break;


        case 'getPartsUsed':
            $id = $_GET['id'] ?? null;
            if(!$id) sendResponse(false, null, 'Report ID is required', 400);

            $result = $serviceHandler->getPartsUsedByReport($id);
            sendResponse($result['success'], $result['data'], $result['message']);
            break;


        default:
            sendResponse(false, null, 'Invalid action specified', 400);
            break;
    }

} catch(Exception $e) {
    sendResponse(false, null, $e->getMessage(), 500);
}