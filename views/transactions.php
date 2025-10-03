<?php
require_once __DIR__ . '/../bootstrap.php';
session_start();
require __DIR__ . '/../backend/handlers/authHandler.php';
$auth = new AuthHandler();
$userSession = $auth->requireAuth('both');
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
                            <div class="card-header">
                                <h5 class="card-title">Transaction List</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Transaction ID</th>
                                                <th>Customer</th>
                                                <th>Appliance</th>
                                                <th>Parts Total</th>
                                                <th>Labor Total</th>
                                                <th>Total Amount</th>
                                                <th>Payment Status</th>
                                                <th>Payment Date</th>
                                                <th>Received By</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Sample Data Row 1 -->
                                            <tr>
                                                <td>2001</td>
                                                <td>Jun Antoni Reus Indino</td>
                                                <td>Samsung Washing Machine</td>
                                                <td>₱1,200.00</td>
                                                <td>₱800.00</td>
                                                <td>₱2,000.00</td>
                                                <td>Paid</td>
                                                <td>2024-07-01</td>
                                                <td>Ren Indino</td>
                                                <td>
                                                    <a href="#" class="update-payment" data-id="2001" data-toggle="modal" data-target="#updatePaymentModal">
                                                        <i class="material-icons" data-toggle="tooltip" title="Update Payment">payment</i>
                                                    </a>
                                                    <a href="#" class="view-transaction" data-toggle="modal" data-target="#transactionFormModal" data-id="2001">
                                                        <i class="material-icons" data-toggle="tooltip" title="View">visibility</i>
                                                    </a>
                                                    <a href="#" class="print-transaction" data-id="2001">
                                                        <i class="material-icons" data-toggle="tooltip" title="Print">print</i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <!-- Sample Data Row 2 -->
                                            <tr>
                                                <td>2002</td>
                                                <td>Louise Juliet Henson</td>
                                                <td>LG Refrigerator</td>
                                                <td>₱2,500.00</td>
                                                <td>₱1,000.00</td>
                                                <td>₱3,500.00</td>
                                                <td>Pending</td>
                                                <td>-</td>
                                                <td>Era Dumangcas</td>
                                                <td>
                                                    <a href="#" class="update-payment" data-id="2002" data-toggle="modal" data-target="#updatePaymentModal">
                                                        <i class="material-icons" data-toggle="tooltip" title="Update Payment">payment</i>
                                                    </a>
                                                    <a href="#" class="view-transaction" data-id="2002">
                                                        <i class="material-icons" data-toggle="tooltip" title="View">visibility</i>
                                                    </a>
                                                    <a href="#" class="print-transaction" data-id="2002">
                                                        <i class="material-icons" data-toggle="tooltip" title="Print">print</i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <!-- Sample Data Row 3 -->
                                            <tr>
                                                <td>2003</td>
                                                <td>Ren ren Indino</td>
                                                <td>Panasonic Air Conditioner</td>
                                                <td>₱1,800.00</td>
                                                <td>₱900.00</td>
                                                <td>₱2,700.00</td>
                                                <td>Paid</td>
                                                <td>2024-07-02</td>
                                                <td>Ren Indino</td>
                                                <td>
                                                    <a href="#" class="update-payment" data-id="2003" data-toggle="modal" data-target="#updatePaymentModal">
                                                        <i class="material-icons" data-toggle="tooltip" title="Update Payment">payment</i>
                                                    </a>
                                                    <a href="#" class="view-transaction" data-id="2003">
                                                        <i class="material-icons" data-toggle="tooltip" title="View">visibility</i>
                                                    </a>
                                                    <a href="#" class="print-transaction" data-id="2003">
                                                        <i class="material-icons" data-toggle="tooltip" title="Print">print</i>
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
                    <div class="modal-content">
                        <div class="modal-header bg-light d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #ccc;">
                            <div class="d-flex align-items-center w-100">
                                <h5 class="modal-title mb-0" id="transactionFormModalLabel">Transaction Form</h5>
                            </div>
                            <button type="button" class="btn btn-light border mr-2" style="font-weight: 500;">
                                <i class="material-icons align-middle">print</i> Print
                            </button>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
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
                                            <label>DOP</label>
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
                                    <div class="row mb-0 align-items-end">
                                        <div class="col-md-9">
                                            <label>Findings</label>
                                        </div>
                                        <div class="col-md-1 text-center">
                                            <label class="form-label p-0 m-0 w-100" style="font-weight: normal;">Shop</label>
                                        </div>
                                        <div class="col-md-1 text-center">
                                            <label class="form-label p-0 m-0 w-100" style="font-weight: normal;">Field</label>
                                        </div>
                                        <div class="col-md-1 text-center">
                                            <label class="form-label p-0 m-0 w-100" style="font-weight: normal;">Out WTY</label>
                                        </div>
                                    </div>
                                    <div class="row mb-2 align-items-center">
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" value="leaking water and draining problems" readonly>
                                        </div>
                                        <div class="col-md-1 text-center d-flex flex-column align-items-center justify-content-center">
                                            <input class="form-check-input" type="checkbox" checked disabled style="width: 1.4em; height: 1.4em;">
                                        </div>
                                        <div class="col-md-1 text-center d-flex flex-column align-items-center justify-content-center">
                                            <input class="form-check-input" type="checkbox" disabled style="width: 1.4em; height: 1.4em;">
                                        </div>
                                        <div class="col-md-1 text-center d-flex flex-column align-items-center justify-content-center">
                                            <input class="form-check-input" type="checkbox" disabled style="width: 1.4em; height: 1.4em;">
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

            <!-- Transaction Form Modal -->
            <div class="modal fade" id="transactionFormModal" tabindex="-1" role="dialog" aria-labelledby="transactionFormModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xxl" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-light d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #ccc;">
                            <div class="d-flex align-items-center w-100">
                                <h5 class="modal-title mb-0" id="transactionFormModalLabel">Transaction Form</h5>
                            </div>
                            <button type="button" class="btn btn-light border mr-2" style="font-weight: 500;">
                                <i class="material-icons align-middle">print</i> Print
                            </button>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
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
                                            <label>DOP</label>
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
                                    <div class="row mb-0 align-items-end">
                                        <div class="col-md-9">
                                            <label>Findings</label>
                                        </div>
                                        <div class="col-md-1 text-center">
                                            <label class="form-label p-0 m-0 w-100" style="font-weight: normal;">Shop</label>
                                        </div>
                                        <div class="col-md-1 text-center">
                                            <label class="form-label p-0 m-0 w-100" style="font-weight: normal;">Field</label>
                                        </div>
                                        <div class="col-md-1 text-center">
                                            <label class="form-label p-0 m-0 w-100" style="font-weight: normal;">Out WTY</label>
                                        </div>
                                    </div>
                                    <div class="row mb-2 align-items-center">
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" value="leaking water and draining problems" readonly>
                                        </div>
                                        <div class="col-md-1 text-center d-flex flex-column align-items-center justify-content-center">
                                            <input class="form-check-input" type="checkbox" checked disabled style="width: 1.4em; height: 1.4em;">
                                        </div>
                                        <div class="col-md-1 text-center d-flex flex-column align-items-center justify-content-center">
                                            <input class="form-check-input" type="checkbox" disabled style="width: 1.4em; height: 1.4em;">
                                        </div>
                                        <div class="col-md-1 text-center d-flex flex-column align-items-center justify-content-center">
                                            <input class="form-check-input" type="checkbox" disabled style="width: 1.4em; height: 1.4em;">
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

            <!-- Footer -->
            <?php include __DIR__ . '/../layout/footer.php'; ?>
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
                tbody.append('<tr><td colspan="10" class="text-center">No Transaction Found</td></tr>');
            }
        });
    </script>
</body>

</html>