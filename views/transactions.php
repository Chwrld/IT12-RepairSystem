<?php
require_once __DIR__ . '/../bootstrap.php';
session_start();
require __DIR__ . '/../backend/handlers/authHandler.php';
$auth = new AuthHandler();
$userSession = $auth->requireAuth('admin');
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Transactions</title>
    <link rel="shortcut Icon" href="../img/Repair.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/custom.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
    <style>
        .modal-xxl {
            max-width: 90vw !important;
            width: 90vw !important;
            margin: 0 auto;
        }

        .modal-xxl .modal-content {
            min-height: 96vh;
            height: auto;
        }
        
        /* Filter Controls Styles */
        .filter-controls {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .filter-controls select {
            min-width: 150px;
        }
        
        .sort-controls {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .sort-controls .form-group {
            margin-bottom: 0;
        }
        
        .sort-controls label {
            margin-bottom: 0;
            margin-right: 5px;
            font-weight: 500;
        }
        
        /* Improved filter alignment */
        .filter-container {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .filter-group label {
            margin-bottom: 0;
            font-weight: 500;
            white-space: nowrap;
        }
        
        /* Print button styling */
        .print-header-btn {
            margin-left: auto;
        }
        
        /* Findings Section Styles */
        .findings-section {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f8f9fa;
        }
        
        .findings-header {
            display: grid;
            grid-template-columns: 1fr auto auto auto;
            gap: 10px;
            margin-bottom: 10px;
            font-weight: 500;
        }
        
        .findings-row {
            display: grid;
            grid-template-columns: 1fr auto auto auto;
            gap: 10px;
            align-items: center;
        }
        
        .checkbox-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .findings-checkbox {
            width: 20px;
            height: 20px;
            margin: 0;
        }
        
        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }
            .print-section, .print-section * {
                visibility: visible;
            }
            .print-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 20px;
                background: white;
            }
            .no-print {
                display: none !important;
            }
            .modal-xxl {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
            }
            .modal-content {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
            .modal-header {
                border-bottom: 2px solid #333 !important;
            }
            .table {
                border-collapse: collapse;
                width: 100%;
                font-size: 12px;
            }
            .table th, .table td {
                border: 1px solid #ddd;
                padding: 6px;
            }
            .table th {
                background-color: #f2f2f2;
                font-weight: bold;
            }
            .findings-section {
                border: 1px solid #000 !important;
                background-color: white !important;
            }
            .findings-checkbox:checked {
                background-color: #000 !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            .card-header {
                background: white !important;
                border-bottom: 2px solid #333 !important;
            }
            .card-title {
                font-size: 18px;
                font-weight: bold;
            }
        }

        /* Ensure all form elements are readonly by default */
        #transactionForm input,
        #transactionForm select,
        #transactionForm textarea {
            background-color: #f8f9fa;
        }

        #transactionForm input:not([readonly]),
        #transactionForm select:not([readonly]),
        #transactionForm textarea:not([readonly]) {
            background-color: #ffffff;
        }
        .status-badge {
            display: inline-block;
            padding: 0.25em 1em;
            border-radius: 999px;
            font-size: 0.95em;
            font-weight: 500;
            color: #fff;
            background: #888;
            min-width: 70px;
            text-align: center;
            letter-spacing: 1px;
        }
        
        .status-paid {
            background: #28a745 !important;
        }
        
        .status-pending {
            background: #ffc107 !important;
            color: #212529;
        }
        
        /* Transaction list print section */
        .transaction-list-print {
            display: none;
        }
        
        @media print {
            .transaction-list-print {
                display: block;
            }
            .transaction-list-print .card {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="body-overlay"></div>

        <!-- Sidebar -->
        <?php include __DIR__ . '/../layout/sidebar.php'; ?>

        <div id="content">
            <!-- Top Navbar -->
            <?php
            $pageTitle = 'Transactions';
            $breadcrumb = 'Transactions';
            include __DIR__ . '/../layout/navbar.php';
            ?>

            <!-- Main Content -->
            <div class="main-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <!-- Card Header with Filter -->
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Transaction List</h5>
                                <div class="filter-container">
                                    <!-- For Date -->
                                    <div class="filter-group">
                                        <label for="dateSort">Sort by:</label>
                                        <select id="dateSort" class="form-control">
                                            <option value="">Select</option>
                                            <option value="latest">Latest</option>
                                            <option value="oldest">Oldest</option>
                                        </select>
                                    </div>
                                    
                                    <!-- Amount -->
                                    <div class="filter-group">
                                        <label for="amountSort">Amount:</label>
                                        <select id="amountSort" class="form-control">
                                            <option value="">Select</option>
                                            <option value="highest">Highest</option>
                                            <option value="lowest">Lowest</option>
                                        </select>
                                    </div>
                                    
                                    <!-- Status -->
                                    <div class="filter-group">
                                        <label for="filterBy">Filter by:</label>
                                        <select id="filterBy" class="form-control">
                                            <option value="all">Select</option>
                                            <option value="Paid">Paid Only</option>
                                            <option value="Pending">Pending Only</option>
                                        </select>
                                    </div>
                                    
                                    <!-- Print Button -->
                                    <button type="button" class="btn btn-light border print-header-btn no-print print-transactions-btn" style="font-weight: 500;">
                                        <i class="material-icons align-middle">print</i> Print List
                                    </button>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="transactionsTable">
                                        <thead>
                                            <tr>
                                                <th>Transaction ID</th>
                                                <th>Customer</th>
                                                <th>Appliance</th>
                                                <th>Total Amount</th>
                                                <th>Payment Status</th>
                                                <th>Payment Date</th>
                                                <th>Received By</th>
                                                <th class="no-print">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="transactionsTableBody">
                                            <!-- Transactions will be loaded dynamically -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hidden print section for transaction list -->
            <div class="transaction-list-print print-section">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Transaction List Report</h5>
                         <span id="print-date"></span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="transactionsPrintTable">
                                <thead>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Customer</th>
                                        <th>Appliance</th>
                                        <th>Total Amount</th>
                                        <th>Payment Status</th>
                                        <th>Payment Date</th>
                                        <th>Received By</th>
                                    </tr>
                                </thead>
                                <tbody id="transactionsPrintTableBody">
                                    <!-- Will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Payment Modal -->
            <div class="modal fade" id="updatePaymentModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="updatePaymentForm">
                            <div class="modal-header">
                                <h4 class="modal-title">Update Payment Status</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="transaction_id" id="update_transaction_id">
                                <div class="form-group">
                                    <label>Payment Status</label>
                                    <select name="payment_status" class="form-control" required>
                                        <option value="Paid">Paid</option>
                                        <option value="Pending">Pending</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Received By</label>
                                    <select name="received_by" class="form-control" required>
                                        <option value="">Select Staff</option>
                                        <!-- Staff options will be populated dynamically -->
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Transaction Form Modal -->
            <div class="modal fade" id="transactionFormModal" tabindex="-1" role="dialog" aria-labelledby="transactionFormModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xxl" role="document">
                    <div class="modal-content print-section">                   
                        <div class="modal-header bg-light d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #ccc;">
                            <div class="d-flex align-items-center w-100">
                                <h5 class="modal-title mb-0" id="transactionFormModalLabel">Transaction Form</h5>
                            </div>
                            <div class="d-flex align-items-center no-print">
                                 <button type="button" class="btn btn-light border mr-2 no-print print-btn" style="font-weight: 500;">
                                    <i class="material-icons align-middle">print</i> Print
                                </button>
                            </div>
                            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="transactionForm">
                            <input type="hidden" name="report_id" id="update_report_id">
                                <div class="container-fluid">
                                    <div class="row mb-2">
                                        <div class="col-md-3">
                                            <label>Customer</label>
                                            <input type="text" class="form-control" name="customer" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Appliance</label>
                                            <input type="text" class="form-control" name="appliance" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Date In</label>
                                            <input type="text" class="form-control" name="date_in" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Status</label>
                                            <input type="text" class="form-control" name="status" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-3">
                                            <label>Dealer</label>
                                            <input type="text" class="form-control" name="dealer" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Date</label>
                                            <input type="text" class="form-control" name="dop" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Date Pulled - Out</label>
                                            <input type="text" class="form-control" name="date_pulled_out" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Service Type</label>
                                            <input type="text" class="form-control" name="service_type" readonly>
                                        </div>
                                    </div>
                                    
                                    <!-- Fixed Findings Section -->
                                    <div class="findings-section">
                                        <div class="findings-header">
                                            <div>Findings</div>
                                            <div class="text-center">Shop</div>
                                            <div class="text-center">Field</div>
                                            <div class="text-center">Out WTY</div>
                                        </div>
                                        <div class="findings-row">
                                            <input type="text" class="form-control" name="findings" readonly>
                                            <div class="checkbox-container">
                                                <input class="findings-checkbox" type="checkbox" id="shop" disabled>
                                            </div>
                                            <div class="checkbox-container">
                                                <input class="findings-checkbox" type="checkbox" id="field" disabled>
                                            </div>
                                            <div class="checkbox-container">
                                                <input class="findings-checkbox" type="checkbox" id="out_wty" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-2">
                                        <div class="col-md-9">
                                            <label>Remarks</label>
                                            <input type="text" class="form-control" name="remarks" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-1 mt-3">
                                        <div class="col-md-12">
                                            <h5 class="fw-bold mb-1">Part Used</h5>
                                        </div>
                                    </div>
                                    <!-- Parts Used Container -->
                                    <div id="parts-container">
                                        <div class="row mb-2 align-items-center g-2 parts-row">
                                            <div class="col-md-3 pe-1">
                                                <input type="text" class="form-control" readonly>
                                            </div>
                                            <div class="col-md-2 px-1">
                                                <input type="text" class="form-control" readonly>
                                            </div>
                                            <div class="col-md-2 px-1">
                                                <input type="text" class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <div class="d-flex flex-row" style="gap: 2rem;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="installation" disabled>
                                                    <label class="form-check-label" for="installation">Installation</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="repair" disabled>
                                                    <label class="form-check-label" for="repair">Repair</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="cleaning" disabled>
                                                    <label class="form-check-label" for="cleaning">Cleaning</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="checkup" disabled>
                                                    <label class="form-check-label" for="checkup">Check-Up</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-8 pe-1">
                                            <label>Total Amount</label>
                                            <div class="input-group mb-0">
                                                <span class="input-group-text">₱</span>
                                                <input type="text" class="form-control" name="total_amount" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-4 ps-1">
                                            <label>Date Repaired</label>
                                            <input type="text" class="form-control" name="date_repaired" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-8 pe-1">
                                            <label>Complaint</label>
                                            <input type="text" class="form-control" name="complaint" readonly>
                                        </div>
                                        <div class="col-md-4 ps-1">
                                            <label>Date Delivered</label>
                                            <input type="text" class="form-control" name="date_delivered" readonly>
                                        </div>
                                    </div>
                                    <div class="row mt-3 mb-1">
                                        <div class="col-md-12">
                                            <h5 class="fw-bold mb-1">Charged Details</h5>
                                        </div>
                                    </div>
                                    <div class="row mb-2 align-items-end">
                                        <div class="col-md-3 pe-1 d-flex flex-column justify-content-end">
                                            <span class="input-group-text">₱</span>
                                            <label class="mb-1">Labor:</label>
                                            <input type="text" class="form-control" id="labor-amount" readonly>
                                        </div>
                                        <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                            <span class="input-group-text">₱</span>
                                            <label class="mb-1">Pull-Out Delivery:</label>
                                            <input type="text" class="form-control" id="pullout-delivery" readonly>
                                        </div>
                                        <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                            <span class="input-group-text">₱</span>
                                            <label class="mb-1">Total:</label>
                                            <input type="text" class="form-control" id="total-serviceCharge" readonly>
                                        </div>
                                        <div class="col-md-3 ps-1 d-flex flex-column justify-content-end">
                                            <span class="input-group-text">₱</span>
                                            <label class="mb-1">Parts Charge:</label>
                                            <input type="text" class="form-control" name="parts_charge" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-4"></div>
                                    <div class="row mb-2">
                                        <div class="col-md-3 pe-1 d-flex flex-column justify-content-end">
                                            <label class="mb-1">Receptionist:</label>
                                            <input type="text" class="form-control" name="receptionist" readonly>
                                        </div>
                                        <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                            <label class="mb-1">Manager:</label>
                                            <input type="text" class="form-control" name="manager" readonly>
                                        </div>
                                        <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                            <label class="mb-1">Technician:</label>
                                            <input type="text" class="form-control" name="technician" readonly>
                                        </div>
                                        <div class="col-md-3 ps-1 d-flex flex-column justify-content-end">
                                            <label class="mb-1">Released By:</label>
                                            <input type="text" class="form-control" name="released_by" readonly>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Scripts -->
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script type="text/javascript">
    $(document).ready(function() {
        // Toggle sidebar
        $(".xp-menubar").on('click', function() {
            $('#sidebar').toggleClass('active');
            $('#content').toggleClass('active');
        });

        $(".xp-menubar,.body-overlay").on('click', function() {
            $('#sidebar,.body-overlay').toggleClass('show-nav');
        });

        // Load transactions on page load
        loadTransactions();
        loadStaffForPaymentModal();

        // Set transaction ID for payment update
        $('.update-payment').click(function() {
            $('#update_transaction_id').val($(this).data('id'));
        });

        $('.view-transaction').click(function() {
            const transactionId = $(this).data('id');
            loadTransactionData(transactionId);
        })

        // Show 'No Transaction Found' if table is empty
        var tbody = $(".table tbody");
        if (tbody.children('tr').length === 0) {
            tbody.append('<tr><td colspan="8" class="text-center">No Transaction Found</td></tr>');
        }
        
        // Print for transaction form
        $('.print-btn').click(function() {
            window.print();
        });
        
        // Print for transaction list
        $('.print-transactions-btn').click(function() {
            prepareTransactionListPrint();
            window.print();
        });

        // Update payment form submission
        $('#updatePaymentForm').submit(function(e) {
            e.preventDefault();
            updatePaymentStatus();
        });
    });

    // Global variables
    let allTransactions = [];

  
// Load staff for payment modal - fixed version
function loadStaffForPaymentModal() {
    $.ajax({
        url: '../backend/api/staff_api.php?action=getStaffsByRole',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            console.log('Staff API Response:', response);
            
            const $staffSelect = $('#updatePaymentForm select[name="received_by"]');
            $staffSelect.empty().append('<option value="">Select Staff</option>');
            
            if(!response.success) {
                console.error('API returned failure:', response.message);
                $staffSelect.append('<option value="">Error: ' + response.message + '</option>');
                return;
            }
            
            let staffArray = null;
            
            // Check for staff data in the response structure
            if (response.data) {
                // Your actual case: response.data.staffs contains the array
                if (response.data.staffs && Array.isArray(response.data.staffs)) {
                    staffArray = response.data.staffs;
                    console.log('Found staff data in response.data.staffs:', staffArray.length, 'items');
                }
                // If staffs is not found, try other possible locations
                else if (Array.isArray(response.data)) {
                    staffArray = response.data;
                    console.log('Found staff data in response.data (direct array)');
                }
                else if (response.data.data && Array.isArray(response.data.data)) {
                    staffArray = response.data.data;
                    console.log('Found staff data in response.data.data');
                }
            }
            
            // If we found staff data, populate the dropdown
            if (staffArray && Array.isArray(staffArray)) {
                console.log('Processing staff array with', staffArray.length, 'items');
                
                staffArray.forEach(staff => {
                    if (staff && staff.staff_id) {
                        const displayName = staff.full_name || staff.username || 'Unknown';
                        const role = staff.role || 'No Role';
                        
                        $staffSelect.append(
                            $('<option></option>')
                                .val(staff.staff_id)
                                .text(`${displayName} (${role})`)
                        );
                    }
                });
                
                if (staffArray.length === 0) {
                    $staffSelect.append('<option value="">No staff members found</option>');
                } else {
                    console.log('Successfully populated staff dropdown with', staffArray.length, 'options');
                }
            } else {
                console.error('Could not find staff data in any expected location.');
                console.error('Response data structure:', response.data);
                $staffSelect.append('<option value="">No staff data available</option>');
                
                // Debug: Show what's actually in the response
                if (response.data) {
                    console.log('Available keys in response.data:', Object.keys(response.data));
                    if (response.data.staffs) {
                        console.log('response.data.staffs exists but is not array:', typeof response.data.staffs, response.data.staffs);
                    }
                }
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading staff:', error);
            console.error('Response text:', xhr.responseText);
            
            const $staffSelect = $('#updatePaymentForm select[name="received_by"]');
            $staffSelect.append('<option value="">Error loading staff list</option>');
        }
    });
}

    // Update payment status
    function updatePaymentStatus() {
        const formData = {
            transaction_id: $('#update_transaction_id').val(),
            payment_status: $('select[name="payment_status"]').val(),
            received_by: $('select[name="received_by"]').val()
        };

        if (!formData.received_by) {
            showAlert('danger', 'Please select staff who received the payment');
            return;
        }

        showLoading(true, '#updatePaymentModal .modal-body');

        $.ajax({
            url: '../backend/api/transaction_api.php?action=updatePayment',
            method: 'PUT',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(formData),
            success: function(response) {
                if(response.success) {
                    showAlert('success', 'Payment status updated successfully');
                    $('#updatePaymentModal').modal('hide');
                    loadTransactions();
                } else {
                    throw new Error(response.message || 'Failed to update payment status');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error updating payment:', error);
                showAlert('danger', 'Failed to update payment status: ' + (xhr.responseJSON?.message || error));
            },
            complete: function() {
                showLoading(false, '#updatePaymentModal .modal-body');
            }
        });
    }

    // Load all transactions
    function loadTransactions() {
        showLoading(true, '.card-body');
        
        $.ajax({
            url: '../backend/api/transaction_api.php?action=getAll',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if(response.success && response.data && Array.isArray(response.data)) {
                    allTransactions = response.data;
                    applySortingAndFiltering();

                    if (typeof updateTransactionStats === 'function') {
                         updateTransactionStats(allTransactions);
                    }
                } else {
                    throw new Error(response.message || 'Failed to load transactions');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading transactions:', error);
                console.error('Response:', xhr.responseText);
                showAlert('danger', 'Failed to load transactions: ' + (xhr.responseJSON?.message || error));
                $('#transactionsTableBody').html('<tr><td colspan="8" class="text-center">Error loading transactions</td></tr>');
            },
            complete: function() {
                showLoading(false, '.card-body');
            }
        });
    }

    // Prepare transaction list for printing
    function prepareTransactionListPrint() {
        // Set current date
        const now = new Date();
        $('#print-date').text(now.toLocaleDateString() + ' ' + now.toLocaleTimeString());
        
        // Copy all transactions to print table
        const $printBody = $('#transactionsPrintTableBody');
        $printBody.empty();
        
        // Get all current transactions from the main table
        $('#transactionsTableBody tr').each(function() {
            const $row = $(this);
            const cells = $row.find('td');
            
            if (cells.length > 0) {
                const printRow = `
                    <tr>
                        <td>${$(cells[0]).text()}</td>
                        <td>${$(cells[1]).text()}</td>
                        <td>${$(cells[2]).text()}</td>
                        <td>${$(cells[3]).text()}</td>
                        <td>${$(cells[4]).text()}</td>
                        <td>${$(cells[5]).text()}</td>
                        <td>${$(cells[6]).text()}</td>
                    </tr>
                `;
                $printBody.append(printRow);
            }
        });
    }
    
    // Sorting and Filtering functionality
    
    // Apply sorting and filtering
    function applySortingAndFiltering() {
        let filteredTransactions = [...allTransactions];
        
        // Apply filter
        const filterValue = $('#filterBy').val();
        if (filterValue !== 'all') {
            filteredTransactions = filteredTransactions.filter(transaction => 
                transaction.payment_status === filterValue
            );
        }
        
        // Apply sorting
        const dateSortValue = $('#dateSort').val();
        const amountSortValue = $('#amountSort').val();
        
        // Date sorting
        if (dateSortValue === 'latest') {
            filteredTransactions.sort((a, b) => new Date(b.payment_date) - new Date(a.payment_date));
        } else if (dateSortValue === 'oldest') {
            filteredTransactions.sort((a, b) => new Date(a.payment_date) - new Date(b.payment_date));
        }
        
        // Amount sorting
        if (amountSortValue === 'highest') {
            filteredTransactions.sort((a, b) => b.total_amount - a.total_amount);
        } else if (amountSortValue === 'lowest') {
            filteredTransactions.sort((a, b) => a.total_amount - b.total_amount);
        }
        
        renderTransactions(filteredTransactions);
    }
    
    // Render transactions to table
    function renderTransactions(transactions) {
        const $tableBody = $('#transactionsTableBody');
        $tableBody.empty();
        
        if (transactions.length === 0) {
            $tableBody.html('<tr><td colspan="8" class="text-center">No transactions found</td></tr>');
            return;
        }
        
        const html = transactions.map(transaction => {
            const statusClass = transaction.payment_status === 'Paid' ? 'status-paid' : 'status-pending';
            const paymentDate = transaction.payment_date || '-';
            
            return `
                <tr>
                    <td>${transaction.id}</td>
                    <td>${transaction.customer_name}</td>
                    <td>${transaction.appliance_name}</td>
                    <td>₱${parseFloat(transaction.total_amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                    <td><span class="status-badge ${statusClass}">${transaction.payment_status}</span></td>
                    <td>${paymentDate}</td>
                    <td>${transaction.received_by_name || transaction.received_by}</td>
                    <td class="no-print">
                        <a href="#" class="update-payment" data-id="${transaction.id}" data-toggle="modal" data-target="#updatePaymentModal">
                            <i class="material-icons" data-toggle="tooltip" title="Update Payment">payment</i>
                        </a>
                        <a href="#" class="view-transaction" data-toggle="modal" data-target="#transactionFormModal" data-id="${transaction.id}">
                            <i class="material-icons" data-toggle="tooltip" title="View">visibility</i>
                        </a>
                    </td>
                </tr>
            `;
        }).join('');
        
        $tableBody.html(html);
        
        // Re-bind events after rendering
        $('.update-payment').click(function() {
            $('#update_transaction_id').val($(this).data('id'));
        });

        $('.view-transaction').click(function() {
            const transactionId = $(this).data('id');
            loadTransactionData(transactionId);
        });
    }
    
    // Initialize sorting and filtering
    $('#dateSort, #amountSort, #filterBy').change(function() {
        applySortingAndFiltering();
    });

    function loadTransactionData(transactionId) {
        showLoading(true, '#transactionFormModal .modal-body');

        $.ajax({
            url: '../backend/api/transaction_api.php?action=getById&id=' + transactionId,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if(response.success && response.data) {
                    populateTransactionForm(response.data);
                    showAlert('success', 'Service report data loaded successfully');
                } else {
                    throw new Error(response.message || 'Failed to load service report data');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading service report:', error);
                showAlert('danger', 'Failed to load service report: ' + (xhr.responseJSON?.message || error));
            },
            complete: function() {
                showLoading(false, '#transactionFormModal .modal-body');
            }
        });
    }

    function populateTransactionForm(data) {
        console.log('Populating transaction form with: ', data);

        $('input[name="customer"]').val(data.customer_name || '');
        $('input[name="appliance"]').val(data.appliance_name || '');
        $('input[name="date_in"]').val(data.date_in || '');
        $('input[name="status"]').val(data.status || '');
        $('input[name="dealer"]').val(data.dealer || '');
        $('input[name="dop"]').val(data.dop || '');
        $('input[name="date_pulled_out"]').val(data.date_pulled_out || '');
        $('input[name="findings"]').val(data.findings || '');
        $('input[name="remarks"]').val(data.remarks || '');

        const location = Array.isArray(data.location) ? data.location : JSON.parse(data.location || '[]');
        $('#shop').prop('checked', location.includes('shop'));
        $('#field').prop('checked', location.includes('field'));
        $('#out_wty').prop('checked', location.includes('out_wty'));
  
        $('input[name="date_repaired"]').val(data.date_repaired || '');
        $('input[name="date_delivered"]').val(data.date_delivered || '');
        $('input[name="complaint"]').val(data.complaint || '');

        const serviceTypes = Array.isArray(data.service_types) ? data.service_types : JSON.parse(data.service_types || '[]');
        $('#installation').prop('checked', serviceTypes.includes('installation'));
        $('#repair').prop('checked', serviceTypes.includes('repair'));
        $('#cleaning').prop('checked', serviceTypes.includes('cleaning'));
        $('#checkup').prop('checked', serviceTypes.includes('checkup'));
        
        $('#labor-amount').val(parseFloat(data.labor || 0).toFixed(2));
        $('#pullout-delivery').val(parseFloat(data.pullout_delivery || 0).toFixed(2));
        $('#total-serviceCharge').val(parseFloat(data.service_charge || 0).toFixed(2));
        $('input[name="total_amount"]').val(parseFloat(data.total_amount || 0).toFixed(2));
        $('input[name="parts_charge"]').val(parseFloat(data.parts_total_charge || 0).toFixed(2));

        $('input[name="receptionist"]').val(data.receptionist || '');
        $('input[name="manager"]').val(data.manager || '');
        $('input[name="technician"]').val(data.technician || '');
        $('input[name="released_by"]').val(data.released_by || '');

        populatePartsUsed(data.parts || []);

        $('#update_report_id').val(data.report_id);
    }

    function populatePartsUsed(parts) {
        $('.parts-row:not(:first)').remove();

        if(parts && parts.length > 0) {
            parts.forEach((part, index) => {
                let $row;

                if(index === 0) {
                    $row = $('.parts-row:first');
                } else {
                    $row = addPartRow();
                }

                $row.find('input').eq(0).val(part.part_name || '');
                $row.find('input').eq(1).val(part.quantity || '');
                $row.find('input').eq(2).val(parseFloat(part.unit_price * part.quantity).toFixed(2));
            });
        } else {
            // Clear the first row if no parts
            $('.parts-row:first').find('input').val('');
        }
    }

    function addPartRow() {
        const newRow = $('.parts-row').first().clone(true, true);
        newRow.find('input').val('');
        $('#parts-container').append(newRow);
        return newRow;
    }

    function showAlert(type, message) {
        $('.alert-notification').remove();
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                ${message}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        `;
        $('body').prepend(alertHtml);
        setTimeout(() => $('.alert').alert('close'), 5000);
    }

    function showLoading(show, element) {
        const $element = $(element);
        if (show) {
            $element.addClass('loading');
            $element.append('<div class="loading-overlay"><div class="spinner-border"></div></div>');
        } else {
            $element.removeClass('loading');
            $element.find('.loading-overlay').remove();
        }
    }
</script>
</body>
</html>