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
$serviceHandler = new ServiceHandler($db);

$method = $_SERVER['REQUEST_METHOD'];

error_log("API Request: " . print_r($_REQUEST, true));
$input = json_decode(file_get_contents('php://input'), true);
if(json_last_error() !== JSON_ERROR_NONE) {
    sendResponse(false, null, 'Invalid JSON input', 400);
}

$action = $_GET['action'] ?? '';

try {
    switch($action) {
        
        case 'getAllServiceReports':
            $result = $serviceHandler->getAllServices();
            sendResponse($result['success'], $result['data'], $result['message']);
            
            break;


        case 'getServiceReport':
            $id = $_GET['id'] ?? null;
            if(!$id || !is_numeric($id)) {
                sendResponse(false, null, 'Invalid report ID', 400);
            }
            $result = $serviceHandler->getServicesById($id);
            sendResponse($result['success'], $result['data'], $result['message']);

            break;


        case 'createServiceReport': 
            if($method !== 'POST') {
                sendResponse(false, null, 'Method not found', 405);
            }
            $result = $serviceHandler->createServiceReport($input);
            sendResponse($result['success'], $result['data'], $result['message'], $result['success'] ? 201 : 400);
           
            break;

        
        case 'updateServiceReport':
            if($method !== 'PUT') {
                sendResponse(false, null, 'Method not allowed', 405);
            }        

            $id = $_GET['id'] ?? null;
            if(!$id) sendResponse(false, null, 'Report ID required', 400);
            $result = $serviceHandler->updateServiceReport($id, $input);
            sendResponse($result['success'], null, $result['message']);

            break;

        
        case 'deleteServiceReport':
            if($method !== 'DELETE') {
                sendResponse(false, null, 'Method not allowed', 405);
            }
            $id = $_GET['id'] ?? null;
            if(!$id) sendResponse(false, null, 'Report ID is required', 400);
    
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
    error_log("API Exception: " . $e->getMessage());
    sendResponse(false, null, $e->getMessage(), 500);
}