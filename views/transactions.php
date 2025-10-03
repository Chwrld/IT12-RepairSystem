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
                                            <!-- Sample Data Row 1 -->
                                            <tr>
                                                <td>2001</td>
                                                <td>Jun Antoni Reus Indino</td>
                                                <td>Samsung Washing Machine</td>
                                                <td>₱2,000.00</td>
                                                <td><span class="status-badge status-paid">Paid</span></td>
                                                <td>2024-07-01</td>
                                                <td>Ren Indino</td>
                                                <td class="no-print">
                                                    <a href="#" class="update-payment" data-id="2001" data-toggle="modal" data-target="#updatePaymentModal">
                                                        <i class="material-icons" data-toggle="tooltip" title="Update Payment">payment</i>
                                                    </a>
                                                    <a href="#" class="view-transaction" data-toggle="modal" data-target="#transactionFormModal" data-id="2001">
                                                        <i class="material-icons" data-toggle="tooltip" title="View">visibility</i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <!-- Sample Data Row 2 -->
                                            <tr>
                                                <td>2002</td>
                                                <td>Louise Juliet Henson</td>
                                                <td>LG Refrigerator</td>
                                                <td>₱3,500.00</td>
                                                <td><span class="status-badge status-pending">Paid</span></td>
                                                <td>2020-06-05</td>
                                                <td>Era Dumangcas</td>
                                                <td class="no-print">
                                                    <a href="#" class="update-payment" data-id="2002" data-toggle="modal" data-target="#updatePaymentModal">
                                                        <i class="material-icons" data-toggle="tooltip" title="Update Payment">payment</i>
                                                    </a>
                                                    <a href="#" class="view-transaction" data-id="2002">
                                                        <i class="material-icons" data-toggle="tooltip" title="View">visibility</i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <!-- Sample Data Row 3 -->
                                            <tr>
                                                <td>2003</td>
                                                <td>Ren ren Indino</td>
                                                <td>Panasonic Air Conditioner</td>
                                                <td>₱2,700.00</td>
                                                <td><span class="status-badge status-paid">Paid</span></td>
                                                <td>2024-07-02</td>
                                                <td>Ren Indino</td>
                                                <td class="no-print">
                                                    <a href="#" class="update-payment" data-id="2003" data-toggle="modal" data-target="#updatePaymentModal">
                                                        <i class="material-icons" data-toggle="tooltip" title="Update Payment">payment</i>
                                                    </a>
                                                    <a href="#" class="view-transaction" data-id="2003">
                                                        <i class="material-icons" data-toggle="tooltip" title="View">visibility</i>
                                                    </a>
                                                </td>
                                            </tr>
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
                        <form>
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
                                        <option value="1">Era Dumangcas</option>
                                        <option value="2">Ren Indino</option>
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
                            <button type="button" class="btn btn-light border mr-2 no-print print-btn" style="font-weight: 500;">
                                <i class="material-icons align-middle">print</i> Print
                            </button>
                            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="container-fluid">
                                    <div class="row mb-2">
                                        <div class="col-md-3">
                                            <label>Customer</label>
                                            <input type="text" class="form-control" value="Jun Antoni Reus Indino" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Appliance</label>
                                            <input type="text" class="form-control" value="Samsung Washing Machine" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Date In</label>
                                            <input type="text" class="form-control" value="06/21/2025" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Status</label>
                                            <input type="text" class="form-control" value="Completed" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-3">
                                            <label>Dealer</label>
                                            <input type="text" class="form-control" value="Imperial Appliance" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Date</label>
                                            <input type="text" class="form-control" value="03/23/2022" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Date Pulled - Out</label>
                                            <input type="text" class="form-control" value="07/01/2025" readonly>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Service Type</label>
                                            <input type="text" class="form-control" value="Repair" readonly>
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
                                            <input type="text" class="form-control" value="leaking water and draining problems" readonly>
                                            <div class="checkbox-container">
                                                <input class="findings-checkbox" type="checkbox" checked disabled>
                                            </div>
                                            <div class="checkbox-container">
                                                <input class="findings-checkbox" type="checkbox" disabled>
                                            </div>
                                            <div class="checkbox-container">
                                                <input class="findings-checkbox" type="checkbox" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-2">
                                        <div class="col-md-9">
                                            <label>Remarks</label>
                                            <input type="text" class="form-control" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-1 mt-3">
                                        <div class="col-md-12">
                                            <h5 class="fw-bold mb-1">Part Used</h5>
                                        </div>
                                    </div>
                                    <!-- Multiple Parts Used Example -->
                                    <div class="row mb-2 align-items-center g-2 parts-row">
                                        <div class="col-md-3 pe-1">
                                            <input type="text" class="form-control" value="Drain Pump hose" readonly>
                                        </div>
                                        <div class="col-md-2 px-1">
                                            <input type="text" class="form-control" value="1" readonly>
                                        </div>
                                        <div class="col-md-2 px-1">
                                            <input type="text" class="form-control" value="1200" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-2 align-items-center g-2 parts-row">
                                        <div class="col-md-3 pe-1">
                                            <input type="text" class="form-control" value="Water Inlet Valve" readonly>
                                        </div>  
                                        <div class="col-md-2 px-1">
                                            <input type="text" class="form-control" value="2" readonly>
                                        </div>
                                        <div class="col-md-2 px-1">
                                            <input type="text" class="form-control" value="500" readonly>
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
                                                    <input class="form-check-input" type="checkbox" id="repair" checked disabled>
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
                                                <input type="text" class="form-control" value="2,000" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-4 ps-1">
                                            <label>Date Repaired</label>
                                            <input type="text" class="form-control" value="06/29/2025" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-8 pe-1">
                                            <label>Complaint</label>
                                            <input type="text" class="form-control" value="washing machine's leaking water and draining problems" readonly>
                                        </div>
                                        <div class="col-md-4 ps-1">
                                            <label>Date Delivered</label>
                                            <input type="text" class="form-control" value="07/01/2025" readonly>
                                        </div>
                                    </div>
                                    <div class="row mt-3 mb-1">
                                        <div class="col-md-12">
                                            <h5 class="fw-bold mb-1">Charged Details</h5>
                                        </div>
                                    </div>
                                    <div class="row mb-2 align-items-end">
                                        <div class="col-md-3 pe-1 d-flex flex-column justify-content-end">
                                            <label class="mb-1">Labor:</label>
                                            <input type="text" class="form-control" value="800" readonly>
                                        </div>
                                        <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                            <label class="mb-1">Pull-Out Delivery:</label>
                                            <input type="text" class="form-control" value="" readonly>
                                        </div>
                                        <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                            <label class="mb-1">Total:</label>
                                            <input type="text" class="form-control" value="2,000" readonly>
                                        </div>
                                        <div class="col-md-3 ps-1 d-flex flex-column justify-content-end">
                                            <label class="mb-1">Parts Charge:</label>
                                            <input type="text" class="form-control" value="1,200" readonly>
                                        </div>
                                    </div>
                                    <div class="row mb-4"></div>
                                    <div class="row mb-2">
                                        <div class="col-md-3 pe-1 d-flex flex-column justify-content-end">
                                            <input type="text" class="form-control" value="Ren Indino" readonly>
                                        </div>
                                        <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                            <input type="text" class="form-control" value="Supervisor" readonly>
                                        </div>
                                        <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                            <input type="text" class="form-control" value="Era Dumangcas" readonly>
                                        </div>
                                        <div class="col-md-3 ps-1 d-flex flex-column justify-content-end">
                                            <input type="text" class="form-control" value="Ren Indino" readonly>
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

            // Set transaction ID for payment update
            $('.update-payment').click(function() {
                $('#update_transaction_id').val($(this).data('id'));
            });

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
            let allTransactions = [
                {
                    id: 2001,
                    customer: "Jun Antoni Reus Indino",
                    appliance: "Samsung Washing Machine",
                    totalAmount: 2000,
                    paymentStatus: "Paid",
                    paymentDate: "2024-07-01",
                    receivedBy: "Ren Indino"
                },
                {
                    id: 2002,
                    customer: "Louise Juliet Henson",
                    appliance: "LG Refrigerator",
                    totalAmount: 3500,
                    paymentStatus: "Pending",
                    paymentDate: "2020-06-05",
                    receivedBy: "Era Dumangcas"
                },
                {
                    id: 2003,
                    customer: "Ren ren Indino",
                    appliance: "Panasonic Air Conditioner",
                    totalAmount: 2700,
                    paymentStatus: "Paid",
                    paymentDate: "2024-07-02",
                    receivedBy: "Ren Indino"
                }
            ];
            
            // Apply sorting and filtering
            function applySortingAndFiltering() {
                let filteredTransactions = [...allTransactions];
                
                // Apply filter
                const filterValue = $('#filterBy').val();
                if (filterValue !== 'all') {
                    filteredTransactions = filteredTransactions.filter(transaction => 
                        transaction.paymentStatus === filterValue
                    );
                }
                
                // Apply sorting
                const dateSortValue = $('#dateSort').val();
                const amountSortValue = $('#amountSort').val();
                
                // Date sorting
                if (dateSortValue === 'latest') {
                    filteredTransactions.sort((a, b) => new Date(b.paymentDate) - new Date(a.paymentDate));
                } else if (dateSortValue === 'oldest') {
                    filteredTransactions.sort((a, b) => new Date(a.paymentDate) - new Date(b.paymentDate));
                }
                
                // Amount sorting
                if (amountSortValue === 'highest') {
                    filteredTransactions.sort((a, b) => b.totalAmount - a.totalAmount);
                } else if (amountSortValue === 'lowest') {
                    filteredTransactions.sort((a, b) => a.totalAmount - b.totalAmount);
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
                    const statusClass = transaction.paymentStatus === 'Paid' ? 'status-paid' : 'status-pending';
                    const paymentDate = transaction.paymentDate || '-';
                    
                    return `
                        <tr>
                            <td>${transaction.id}</td>
                            <td>${transaction.customer}</td>
                            <td>${transaction.appliance}</td>
                            <td>₱${transaction.totalAmount.toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                            <td><span class="status-badge ${statusClass}">${transaction.paymentStatus}</span></td>
                            <td>${paymentDate}</td>
                            <td>${transaction.receivedBy}</td>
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
            }
            
            // Initialize sorting and filtering
            $('#dateSort, #amountSort, #filterBy').change(function() {
                applySortingAndFiltering();
            });
            
            // Initial render
            applySortingAndFiltering();
        });
    </script>
</body>
</html>