<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Service Report</title>
    <link rel="shortcut Icon" href="../img/Repair.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/custom.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
    <style>
        .icon-btn {
            background: #ececec;
            border: 1.5px solid #ececec;
            border-radius: 8px;
            transition: background 0.2s, border 0.2s, box-shadow 0.2s;
        }

        .icon-btn:hover,
        .icon-btn:focus {
            background: #f8f9fa;
            border-color: #bdbdbd;
            box-shadow: 0 2px 8px rgba(53, 59, 72, 0.10);
        }

        .blink-badge {
            animation: blink-badge 1.2s infinite alternate;
        }

        @keyframes blink-badge {
            0% {
                opacity: 1;
            }

            100% {
                opacity: 0.5;
            }
        }

        .actions-col {
            min-width: 180px; /* Adjust as needed */
        }
        .actions-col a {
            display: inline-block;
            margin-right: 8px;
            vertical-align: middle;
        }
        .actions-col a:last-child {
            margin-right: 0;
        }

        .alert-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            animation: slideIn 0.5s forwards;
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

         .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .loading {
            position: relative;
        }
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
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
            $pageTitle = 'Service Report';
            $breadcrumb = 'Service Report';
            include __DIR__ . '/../layout/navbar.php';
            ?>

            <!-- Main Content -->
            <div class="main-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Service Report Form</h5>
                                <button type="button" class="btn icon-btn position-relative p-2" data-toggle="modal" data-target="#serviceReportListModal">
                                    <i class="material-icons align-middle" style="font-size: 2em; color: #353b48;">list</i>
                                    <span id="report-badge" class="position-absolute blink-badge" style="display:none; top: 2px; right: 2px; width: 12px; height: 12px; background: #ff6b6b; border-radius: 50%;"></span>
                                </button>
                            </div>
                            <div class="card-body">
                                <form id="serviceReportForm" method="post" action="">
                                    <div class="container-fluid">
                                        <!-- First Row: Customer, Appliance, Date In, Status -->
                                        <div class="row mb-2">
                                            <div class="col-md-3">
                                                <label>Customer</label>
                                               <!-- <input type="text" class="form-control" name="customer" placeholder="Enter Name">-->
                                                <select class="form-control customer-select" name="customer" id="customer-select">
                                                    <option value="">Select Customer</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Appliance</label>
                                                <select class="form-control appliance-select" name="appliance" id="appliance-select">
                                                    <option>Select Appliance</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Date In</label>
                                                <input type="date" class="form-control" name="date_in" id="date-in">
                                            </div>
                                            <div class="col-md-3">
                                                <label>Status</label>
                                                <select class="form-control" name="status" required>
                                                    <option value="">Select Status</option>
                                                    <option value="Pending">Pending</option>
                                                    <option value="Completed">Completed</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Second Row: Dealer, DOP, Date Pulled-Out, Service Type -->
                                        <div class="row mb-2">
                                            <div class="col-md-3">
                                                <label>Dealer</label>
                                                <input type="text" class="form-control" name="dealer">
                                            </div>
                                            <div class="col-md-3">
                                                <label>DOP</label>
                                                <input type="date" class="form-control" name="dop">
                                            </div>
                                            <div class="col-md-3">
                                                <label>Date Pulled - Out</label>
                                                <input type="date" class="form-control" name="date_pulled_out">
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
                                                <input type="text" class="form-control" name="findings">
                                            </div>
                                            <div class="col-md-1 text-center d-flex flex-column align-items-center justify-content-center">
                                                <input class="form-check-input" type="checkbox" name="shop" id="shop" style="width: 1.4em; height: 1.4em;">
                                            </div>
                                            <div class="col-md-1 text-center d-flex flex-column align-items-center justify-content-center">
                                                <input class="form-check-input" type="checkbox" name="field" id="field" style="width: 1.4em; height: 1.4em;">
                                            </div>
                                            <div class="col-md-1 text-center d-flex flex-column align-items-center justify-content-center">
                                                <input class="form-check-input" type="checkbox" name="out_wty" id="out_wty" style="width: 1.4em; height: 1.4em;">
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-9">
                                                <label>Remarks</label>
                                                <input type="text" class="form-control" name="remarks">
                                            </div>
                                        </div>
                                        <!-- Part Used Section Header -->
                                        <div class="row mb-1 mt-3">
                                            <div class="col-md-12">
                                                <h5 class="fw-bold mb-1">Part Used</h5>
                                            </div>
                                        </div>
                                        <!-- Parts Container for dynamic rows -->
                                        <div id="parts-container">
                                            <div class="row mb-2 align-items-center g-2 parts-row">
                                                <div class="col-md-3 pe-1">
                                                    <select class="form-control part-select" name="part_used[]">
                                                        <option value="">Select Part</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2 px-1">
                                                    <input type="number" class="form-control quantity-input" name="quantity[]" placeholder="Quantity" min="1">
                                                </div>
                                                <div class="col-md-2 px-1">
                                                    <input type="number" class="form-control amount-input" name="amount[]" placeholder="Amount" readonly>
                                                </div>
                                                <div class="col-md-1 px-1 d-flex justify-content-end align-items-center">
                                                    <button type="button" class="btn btn-danger remove-part d-flex align-items-center justify-content-center" style="display:none;">
                                                        <span class="material-icons" style="font-size: 1.2em;">delete</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end mb-2">
                                            <button type="button" class="btn btn-primary add-part d-flex align-items-center justify-content-center" id="add-part"><i class="material-icons me-1">add</i> Add Part</button>
                                        </div>
                                        <!-- Checkboxes Row -->
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <div class="d-flex flex-row" style="gap: 2rem;">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="installation" id="installation">
                                                        <label class="form-check-label" for="installation">Installation</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="repair" id="repair">
                                                        <label class="form-check-label" for="repair">Repair</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="cleaning" id="cleaning">
                                                        <label class="form-check-label" for="cleaning">Cleaning</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="checkup" id="checkup">
                                                        <label class="form-check-label" for="checkup">Check-Up</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Total Amount and Date Repaired Row -->
                                        <div class="row mb-2">
                                             <div class="col-md-8 pe-1">
                                                <label>Total Service Charge</label>
                                                <div class="input-group mb-0">
                                                    <span class="input-group-text">₱</span>
                                                    <input type="text" class="form-control" name="total_serviceCharge" id="total-serviceCharge" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-8 pe-1">
                                                <label>Total Amount</label>
                                                <div class="input-group mb-0">
                                                    <span class="input-group-text">₱</span>
                                                    <input type="text" class="form-control" name="total_amount" id="total-amount" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-4 ps-1">
                                                <label>Date Repaired</label>
                                                <input type="date" class="form-control" name="date_repaired">
                                            </div>
                                        </div>
                                        <!-- Complaint and Date Delivered Row -->
                                        <div class="row mb-2">
                                            <div class="col-md-8 pe-1">
                                                <label>Complaint</label>
                                                <textarea class="form-control" name="complaint" id="complaint" rows="2"></textarea>
                                            </div>
                                            <div class="col-md-4 ps-1">
                                                <label>Date Delivered</label>
                                                <input type="date" class="form-control" name="date_delivered">
                                            </div>
                                        </div>
                                        <!-- Charged Details Section Header -->
                                        <div class="row mt-3 mb-1">
                                            <div class="col-md-12">
                                                <h5 class="fw-bold mb-1">Charged Details</h5>
                                            </div>
                                        </div>
                                        <!-- Charged Details Row -->
                                        <div class="row mb-2 align-items-end">
                                            <div class="col-md-3 pe-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Labor:</label>
                                                <input type="number" class="form-control" name="labor" id="labor-amount" value="0.00" min="0" step="1.00">
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Pull-Out Delivery:</label>
                                                <input type="number" class="form-control" name="pullout_delivery" id="pullout-delivery" value="0.00" min="0" step="1.00">
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Total:</label>
                                                <input type="number" class="form-control" name="total_amount" id="total-amount-2" readonly>
                                            </div>
                                            <div class="col-md-3 ps-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Parts Charge:</label>
                                                <input type="number" class="form-control" name="parts_charge" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-4"></div>
                                        <!-- Signature Fields Row -->
                                        <div class="row mb-2">

                                            <div class="col-md-3 pe-1 d-flex flex-column justify-content-end">
                                                <!--<input type="text" class="form-control" name="receptionist" placeholder="Receptionist">-->
                                                <label class="mb-1">Receptionist:</label>
                                                <select name="receptionist" id="receptionist-select" class="form-control staff-select" data-role="Cashier">
                                                    <option value="">Receptionist</option>
                                                </select>
                                                
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <!--<input type="text" class="form-control" name="supervisor" placeholder="Supervisor">-->
                                                <label class="mb-1">Manager:</label>
                                                <select name="manager" id="manager-select" class="form-control staff-select" data-role="Manager">
                                                    <option value="">Manager</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <!--<input type="text" class="form-control" name="technician" placeholder="Technician">-->
                                                <label class="mb-1">Technician:</label>
                                                <select name="technician" id="technician-select" class="form-control staff-select" data-role="Technician">
                                                    <option value="">Technician</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 ps-1 d-flex flex-column justify-content-end">
                                                <!--<input type="text" class="form-control" name="released_by" placeholder="Released By:">-->
                                                <label class="mb-1">Released By:</label>
                                                <select name="released_by" id="released-by-select" class="form-control staff-select" data-role="Cashier">
                                                    <option value="">Released By</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4" style="gap: 1rem;">
                                            <button type="button" class="btn btn-secondary px-4" id="cancel-button">Cancel</button>
                                                <input type="hidden" name="report_id" id="report_id">
                                            <button type="submit" class="btn btn-primary px-4" style="background-color: #0066e6; border: none;">Submit Report</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Report Modal -->
                <div class="modal fade" id="editReportModal">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form>
                                <div class="modal-header">
                                    <h4 class="modal-title">Update Service Report</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="report_id" id="edit_report_id">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select name="status" id="edit_status" class="form-control" required>
                                                    <option value="">Select Status</option>
                                                    <option value="Pending">Pending</option>
                                                    <option value="Completed">Completed</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Cost</label>
                                                <input type="number" name="cost" id="edit_cost" class="form-control" step="0.01">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Date Repaired</label>
                                                <input type="date" name="date_repaired" id="edit_date_repaired" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Date Delivered</label>
                                                <input type="date" name="date_delivered" id="edit_date_delivered" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Service Report List Modal -->
                <div class="modal fade" id="serviceReportListModal" tabindex="-1" aria-labelledby="serviceReportListModalLabel" aria-hidden="true">
                    <div class="modal-dialog d-flex align-items-start justify-content-center" style="max-width: 1200px; width: 98%; min-height: 100vh; margin-top: 20vh;">
                        <div class="modal-content" style="border-radius: 18px;">
                            <div class="modal-header justify-content-center">
                                <h4 class="modal-title w-100 text-center" id="serviceReportListModalLabel">Service Report List</h4>
                                <button type="button" class="close position-absolute" style="right: 20px; top: 18px;" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body p-0">
                                <div class="table-responsive">
                                    <table class="table mb-0" style="font-family: 'Poppins', sans-serif;">
                                        <thead class="thead-light">
                                            <tr>
                                                <th style="white-space: nowrap;">Report ID</th>
                                                <th>Customer</th>
                                                <th>Appliance</th>
                                                <th>Service Type</th>
                                                <th>Date In</th>
                                                <th>Status</th>
                                                <th>Total</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <!--Data are placed here-->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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
        const API_BASE_URL = '../../RepairSystem/backend/api/';
        const CUSTOMER_APPLIANCE_API_URL = API_BASE_URL + 'customer_appliance_api.php';
        const PARTS_API_URL = API_BASE_URL + 'parts_api.php';
        const SERVICES_API_URL = API_BASE_URL + 'service_api.php';
        const STAFF_API_URL = API_BASE_URL + 'staff_api.php';

        $(document).ready(function() {
            initializeServiceReport();
            calculateTotals();

            $(".xp-menubar").on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });

            $(".xp-menubar,.body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });
        });


        async function initializeServiceReport() {
            try {
                bindEventHandlers();
                await loadInitialData();
            } catch(error) {
                console.error("Initialization failed: ", error);
                showAlert('danger', 'Failed to initialize application: ' + error.message);
            }
        }


        function bindEventHandlers() {

            $('#serviceReportForm').on('submit', handleFormSubmit);

            $(document).on('click', '#add-part', function() {
                addPartRow();
            });
            $(document).on('click', '.remove-part', removePartRow);

            $(document).on('change', '.part-select', function() {
                const partId = $(this).val();
                if(partId && isPartAlreadyUsed(partId, $(this))) {
                    showAlert('warning', 'This part is already added/included in the service form');
                    $(this).val('');
                    return;
                }
                updatePartsDetails($(this).closest('.parts-row'));
                calculateTotals();
            });

             $(document).on('input', '.quantity-input', function() {
                updatePartsDetails($(this).closest('.parts-row'));
            });
  
            $('#installation, #repair, #cleaning, #checkup').on('change', calculateTotals);
            $('#labor-amount').on('input', calculateTotals);
            $('#pullout-delivery').on('input', calculateTotals);

            $('#cancel-button').click(resetForm);

            $('#serviceReportListModal').on('show.bs.modal', loadServiceReports);
        }


        async function callServiceAPI(action, data = null, id = null) {
            try {
                const url = `${SERVICES_API_URL}?action=${action}${id ? `&id=${id}` : ''}`;

                    switch(action) {
                        case 'create':
                            return await createService(url, data);
                        break;

                        case 'update':
                            return await updateService(url, data);
                        break;

                        case 'delete': 
                            return await deleteService(url);
                        break;

                        case 'getAll':
                            return await fetchService(url);
                        break;

                        case 'getById':
                            return await fetchService(url);
                        break;

                        default:
                            throw new Error(`Unknown action: ${action}`);
                    }

            } catch(error){
                console.error(`${action} Error: `, error);
                throw new Error(error.responseJSON?.message || error.statusText || 'API request failed');
            }
        }


        async function createService(url, data) {
            const response = await $.ajax({
                url: url,
                method: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(data),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' 
                }
            });
            return validateResponse(response, 'create');
        }

        async function updateService(url, data) {
            const response = await $.ajax({
                url: url,
                method: 'PUT',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(data),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            return validateResponse(response, 'update');
        }       
        
        async function deleteService(url) {
            const response = await $.ajax({
                url: url,
                method: 'DELETE',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                } 
            });
            return validateResponse(response, 'delete');
        }

        async function fetchService(url) {
            const response = await $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            return validateResponse(response, 'fetch');
        }

        function validateResponse(response, action) {
            if(!response.success) {
                const defaultMessages = {
                    'create': 'Failed to create service report',
                    'update': 'Failed to update service report',
                    'delete': 'Failed to delete service report',
                    'fetch': 'Failed to fetch service reports\' data'
                };
                throw new Error(response.message || defaultMessages[action] || 'Operation failed');
            }
            return response;
        }

        function gatherFormData() {
            const formatDateForPHP = (dateStr) => {
                if(!dateStr) return null;
                return new Date(dateStr).toISOString().split('T')[0];
            };

            const formData = {
                //service report 
                customer_fullname: $('#customer-select option:selected').text(),
                appliance_name: $('#appliance-select option:selected').text(),
                date_in: formatDateForPHP($('#date-in').val()),
                status: $('select[name="status"]').val(),
                dealer: $('input[name="dealer"]').val(),
                DOP: formatDateForPHP($('input[name="dop"]').val()),
                date_pulled_out: formatDateForPHP($('input[name="date_pulled_out"]').val()),
                findings: $('input[name="findings"]').val(),
                remarks: $('input[name="remarks"]').val(),
                location: [],

                //service detials
                service_type: [],
                date_repaired: formatDateForPHP($('input[name="date_repaired"]').val()),
                date_delivered: formatDateForPHP($('input[name="date_delivered"]').val()),
                complaint: $('textarea[name="complaint"]').val(),
                labor: parseFloat($('#labor-amount').val()) || 0,
                pullout_delivery: parseFloat($('#pullout-delivery').val()) || 0,
                parts_TotalCharge: parseFloat($('input[name="parts_charge"]').val()) || 0,
                total_serviceCharge: parseFloat($('#total-serviceCharge').val()) || 0,
                total_amount: parseFloat($('#total-amount-2').val()) || 0,
                receptionist: $('#receptionist-select option:selected').text(),
                manager: $('#manager-select option:selected').text(),
                technician: $('#technician-select option:selected').text(),
                released_by: $('#released-by-select option:selected').text(),

                parts: []
            };

            if($('#shop').is(':checked')) formData.location.push('shop');
            if($('#field').is(':checked')) formData.location.push('field');
            if($('#out_wty').is(':checked')) formData.location.push('out_wty');

            if($('#installation').is(':checked')) formData.service_type.push('installation');
            if($('#repair').is(':checked')) formData.service_type.push('repair');
            if($('#cleaning').is(':checked')) formData.service_type.push('cleaning');
            if($('#checkup').is(':checked')) formData.service_type.push('checkup');

            $('.parts-row').each(function() {
                const partText = $(this).find('.part-select option:selected').text();
                const partName = partText.split(' (')[0];
                const quantity = parseFloat($(this).find('.quantity-input').val()) || 0;
                const unitPrice = parseFloat($(this).find('.part-select option:selected').data('price')) || 0;

                if(partName && quantity > 0) {
                    formData.parts.push({
                        parts_name: partName,
                        parts_quantity: quantity,
                        parts_unitPrice: unitPrice,
                        parts_total: quantity * unitPrice
                    });
                }
            });

            const reportId = $('#report_id').val();
            if(reportId) {
                formData.report_id = reportId;
            }
            return formData;
        }

        //create process
        async function handleFormSubmit(e) {
            e.preventDefault();
            if(!validateForm()) return;

            try {
                showLoading(true);
                const formData = gatherFormData();
                const action = $('#report_id').val() ? 'update' : 'create';
                const response = await callServiceAPI(action, formData, $('#report_id').val());

                if(!response.success) {
                    throw new Error(response.message);
                }

                if(!formData.report_id) {
                    $('#report_id').val(response.data.ReportID);
                }

                showAlert('success', `Report ${formData.report_id ? 'updated' : 'created'} successfully`);

                await loadServiceReports();

            } catch(error) {
                showAlert('danger', error.message);
            } finally {
                showLoading(false);
            }
        }

        //read process 
        async function loadInitialData() {
            try {
                await Promise.all([
                    loadDropdown('customer', '.customer-select'),
                    loadDropdown('parts', '.part-select')
                ]);

                //load specific staff dropdowns
                await Promise.all([
                    ...$('.staff-select').map(function() {
                        return loadDropdown('staff', $(this));
                    }).get()
                ]);

                const $applianceSelect = $('.appliance-select');
                $applianceSelect.empty()
                    .append($('<option></option>').val('').text('Select Appliance'));

                $(document).on('change', '#customer-select', function() {
                    const customerId = $(this).val();
                    if(customerId) {
                        loadDropdown('appliance', '.appliance-select', customerId);
                    } else {
                        $applianceSelect.empty()
                            .append($('<option></option>').val('').text('Select Appliance'));
                    }
                });

                $applianceSelect.on('mousedown', function() {
                    if(!$('#customer-select').val()) {
                        showAlert('warning', 'Please select a customer first');
                        $(this).val('');
                        return false;
                    }
                });

            } catch(error) {
                console.error("Failed to load initial data:", error);
                showAlert('danger', 'Failed to load initial data');
            }
        }
        
        
        
        
        /* WORKINGGGGGGGGGG async function loadInitialData() { WORKINGGGGGGGG
            try {
                await Promise.all([
                    loadDropdown('customer', '.customer-select'),
                    loadDropdown('parts', '.part-select'),
                    loadDropdown('staff', '.staff-select')
                ]);

                const $applianceSelect = $('.appliance-select');
                $applianceSelect.empty()
                    .append($('<option></option>').val('').text('Select Appliance'));

                $(document).on('change', '#customer-select', function() {
                    const customerId = $(this).val();
                    if(customerId) {
                        loadDropdown('appliance', '.appliance-select', customerId);
                    } else {
                        $applianceSelect.empty()
                            .append($('<option></option>').val('').text('Select Appliance'));
                    }
                });

                $applianceSelect.on('mousedown', function() {
                    if(!$('#customer-select').val()) {
                        showAlert('warning', 'Please select a customer first');
                        $(this).val('');
                        return false;
                    }
                });

            } catch(error) {
                console.error("Failed to load initial data:", error);
                showAlert('danger', 'Failed to load initial data');
            }
        }*/
        
        /*async function loadInitialData() {
            try {
                await loadDropdown('customer', '.customer-select');
                await loadDropdown('parts', '.part-select');
                await loadDropdown('staff', '.staff-select');
            
                const $applianceSelect = $('.appliance-select');
                $applianceSelect.empty().append($('<option></option>').val('').text('Select a Customer first')).prop('disabled', true);

                $(document).on('change', '#customer-select', function() {
                    const customerId = $(this).val();
                    const $applianceSelect = $('.appliance-select');

                    if(customerId) {
                        $applianceSelect.prop('disabled', false);
                        loadDropdown('appliance', '.appliance-select', customerId);
                    } else {
                        $applianceSelect.empty().append($('<option></option>').val('').text('Select a Customer first')).prop('disabled', true).val('');
                    }
                });
            } catch (error) {
                console.error("Failed to load initial data:", error);
                showAlert('danger', 'Failed to load initial data');
            }
        }*/


        /*async function loadInitialData() {
            try {
                await Promise.all([
                    loadDropdown('customer', '.customer-select'),
                    loadDropdown('appliance', '.appliance-select'),
                    loadDropdown('parts', '.part-select'),
                    loadDropdown('staff', '.staff-select')
                ]);

                $(document).on('change', '#customer-select', function() {
                    const customerId = $(this).val();
                    const $applianceSelect = $('.appliance-select');
                    if(customerId) {
                        loadDropdown('appliance', '.appliance-select', customerId);
                    } else {
                        $applianceSelect.empty()
                            .append($('<option></option>').val('').text('Select a Customer first'))
                            .prop('disabled', true)
                            .val('');
                    }
                });

            } catch(error) {
                console.error("Failed to load initial data:", error);
                showAlert('danger', 'Failed to load initial data');
            }
        }*/

        /*async function loadDropdown(type, selector) {
            try {
                let url, transformFn;

                switch(type) {

                    case 'customer':
                            url = CUSTOMER_APPLIANCE_API_URL + '?action=getAllCustomers';
                            transformFn = item => ({
                                value: item.CustomerID, 
                                text: `${item.FullName}`
                            });        
                        break;

                    case 'appliance':
                            url = CUSTOMER_APPLIANCE_API_URL + '?action=getAllAppliances';
                            transformFn = item => ({
                                value: item.ApplianceID, 
                                text: `${item.Brand} (${item.Category})`
                            });
                        break;

                    case 'parts':
                            url = PARTS_API_URL + '?action=getAllParts';
                            transformFn = item => ({
                                value: item.PartID,
                                text: `${item.Part_No} (${item.Quantity_Stock} available) - ₱${item.Price}`,
                                price: item.Price
                            });
                        break;

                    case 'staff':
                            url = STAFF_API_URL + '?action=getAllStaffs';
                            transformFn = item => ({
                                value: item.StaffID, 
                                text: `${item.Fullname} (${item.Role})`
                            });
                        break;

                    default:
                            return;
                        break;
                }

                const response = await $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json'
                });

                if(response?.success && response.data) {
                    const items = Array.isArray(response.data.data) ? response.data.data : response.data;
                    const $dropdowns = $(selector);

                    $dropdowns.each(function() {
                        const $dropdown = $(this);
                        $dropdown.empty().append(`<option value="">Select ${type}</option>`);

                        items.forEach(item => {
                            const optionData = transformFn(item);
                            const $option = $('<option></option>')
                                .val(optionData.value)
                                .text(optionData.text);

                            if(optionData.price) {
                                $option.data('price', optionData.price);
                            }
                            $dropdown.append($option);
                        });
                    });
                    
                }

            } catch(error) {
                console.error(`Error loading ${type}:`, error);
                showAlert('danger', `Error loading ${type}: ${error.statusText || 'Unknown error'}`);
            }
        }*/

        async function loadDropdown(type, selector, customerId = null) {
            try {
                let url, transformFn, dependent = false;

                switch(type) {
                    case 'customer':
                        url = CUSTOMER_APPLIANCE_API_URL + '?action=getAllCustomers';

                        transformFn = item => ({
                            value: item.CustomerID,
                            text: `${item.FullName}`
                        });
                        break;

                    case 'appliance':
                        if(customerId) {
                            //dependent appliance looking for specific customer
                            url = CUSTOMER_APPLIANCE_API_URL + `?action=getAppliancesByCustomerId&customerId=${customerId}`;

                            transformFn = item => ({
                                value: item.ApplianceID,
                                text: `${item.Brand} (${item.Category || 'No Model'})`
                            });
                            dependent = true;
                        } else {
                            //independent appliance loading(show all appliance)
                            url = CUSTOMER_APPLIANCE_API_URL + '?action=getAllAppliances';

                            transformFn = item => ({
                                value: item.ApplianceID,
                                text: `${item.Brand} (${item.Category})`
                            });
                        }
                        break;

                    case 'parts':
                        url = PARTS_API_URL + '?action=getAllParts';

                        transformFn = item => ({
                            value: item.PartID,
                            text: `${item.Part_No} (${item.Quantity_Stock} available - ₱${item.Price})`,
                            price: item.Price  
                        });
                        break;
                    
                    case 'staff':
                        const role = $(selector).data('role');
                        if(role) {
                            url = STAFF_API_URL + `?action=getStaffsByRole&role=${encodeURIComponent(role)}`;
                        } else {
                            url = STAFF_API_URL + '?action=getAllStaffs';
                        }
                        
                        transformFn = item => ({
                            value: item.StaffID,
                            text: `${item.FullName || item.Username} (${item.Role})`
                        });
                        break;
                    
                        /*case 'staff':
                        url =  STAFF_API_URL + '?action=getAllStaffs';

                        transformFn = item => ({
                            value: item.StaffID,
                            text: `${item.FullName} (${item.Role})`
                        });
                        break;*/

                    default:
                        return;
                }

                const response = await $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json'
                });

                if(response?.success && response.data) {
                    const items = Array.isArray(response.data.data) ? response.data.data : response.data;
                    const $dropdowns = $(selector);

                    $dropdowns.each(function() {
                        const $dropdown = $(this);
                        const defaultText = dependent ? 'Select an Appliance' : `Select ${type}`;

                        $dropdown.empty().append(`<option value="">${defaultText}</option>`);

                        if(items.length === 0 && dependent) {
                            $dropdown.append('<option value="">No appliances found</option>');
                        } else {
                            items.forEach(item => {
                                const optionData = transformFn(item);
                                const $option = $('<option></option>')
                                    .val(optionData.value)
                                    .text(optionData.text);

                                    if(optionData.price) {
                                        $option.data('price', optionData.price);
                                    }
                                    $dropdown.append($option);
                            });
                        }

                        //enable/disable based on dependency and content
                        if(type === 'appliance') {
                            $dropdown.prop('disabled', !customerId || items.length === 0);
                        }
                    });
                }

            } catch (error) {
                console.error(`Error loading ${type}:`, error);
                const $dropdowns = $(selector);
                $dropdowns.empty().append(`<option value="">Error loading ${type}</option>`).prop('disabled', true);

                if(type === 'appliance') {
                    showAlert('danger', `Error loading appliances: ${error.statusText || 'Unknown error'}`);
                }
            }
        }
        

        //update process
        async function loadReportForEditing(reportId) {
            try {
                showLoading(true, '#serviceReportForm');

                const response = await callServiceAPI('getById', null, reportId);
                if(!response.success || !response.data) {
                    throw new Error(response.message || 'Report not found');
                }

                const report = response.data;
                console.log('Report Data:', report);

                resetForm();

                //basic report info
                $('#report_id').val(report.ReportID);
                $('#date-in').val(report.Date_In);
                $('select[name="status"]').val(report.Status);
                $('input[name="dealer"]').val(report.Dealer || '');
                $('input[name="dop"]').val(report.DOP || '');
                $('input[name="date_pulled_out"]').val(report.Date_pulled_out || '');
                $('input[name="findings"]').val(report.Findings || '');
                $('input[name="remarks"]').val(report.Remarks || '');
                $('textarea[name="complaint"]').val(report.Complaint || '');

                //location
                const location = Array.isArray(report.Location) ? report.Location : JSON.parse(report.Location || '[]');
                $('#shop').prop('checked', location.includes('shop'));
                $('#field').prop('checked', location.includes('field')); 
                $('#out_wty').prop('checked', location.includes('out_wty'));

                //service type 
                const serviceTypes = Array.isArray(report.Service_Types) ? report.Service_Types : JSON.parse(report.Service_Types || '[]');
                $('#installation').prop('checked', serviceTypes.includes('installation'));
                $('#repair').prop('checked', serviceTypes.includes('repair'));
                $('#cleaning').prop('checked', serviceTypes.includes('cleaning'));
                $('#checkup').prop('checked', serviceTypes.includes('checkup'));

                //numeric fields
                $('#labor-amount').val(report.Labor || '0.00');
                $('#pullout-delivery').val(report.PullOut_Delivery || '0.00');
                $('#total-serviceCharge').val(report.Service_Charge || '0.00' );
                $('#total-amount').val(report.Total_Amount || '0.00');
                $('#total-amount-2').val(report.Total_Amount || '0.00');
                $('input[name="parts_charge"]').val(report.parts_TotalCharge || '0.00');

                //set dates
                $('input[name="date_repaired"]').val(report.Date_Repaired || '');
                $('input[name="date_delivered"]').val(report.Date_Delivered || '');

                //load dropdowns first
                await loadDropdown('customer', '.customer-select');
                await loadDropdown('appliance', '.appliance-select');
                await loadDropdown('parts', '.part-select');
                await loadDropdown('staff', '.staff-select');

                //set customer and appliance
                setDropdownValue('#customer-select', report.CustomerName);
                setDropdownValue('#appliance-select', report.ApplianceName);

                //set staff
                setDropdownValue('#receptionist-select', report.Receptionist);
                setDropdownValue('#manager-select', report.Manager);
                setDropdownValue('#technician-select', report.Technician);
                setDropdownValue('#released-by-select', report.Released_By);

                //handle parts
                if(report.parts && report.parts.length > 0) {
                    //clear existing parts except first row
                    $('#parts-container .parts-row:not(:first)').remove();

                    for(let i = 0; i < report.parts.length; i++) {
                        const part = report.parts[i];
                        let $row;

                        if(i === 0) {
                            //use first existing row
                            $row = $('#parts-container .parts-row:first');
                        } else {
                            //add new rows for additional parts
                            $row = addPartRow();
                        }

                        //find or create option for this part
                        const $select = $row.find('.part-select');
                        let $option = $select.find(`option:contains("${part.Part_Name}")`);

                        if($option.length === 0) {
                            //add option if not found
                            $select.append(`
                                <option value="custom" selected data-price="${part.Unit_Price}">
                                    ${part.Part_Name} - ₱${part.Unit_Price}
                                </option>`);

                                $option = $select.find('option:last');
                        }

                        $option.prop('selected', true);
                        $row.find('.quantity-input').val(part.Quantity);
                        $row.find('.amount-input').val((part.Quantity * part.Unit_Price).toFixed(2));
                    }
                }

                calculateTotals();
                $('#serviceReportListModal').modal('hide');
            } catch(error) {
                console.error('Error loading report:', error);
                showAlert('danger', 'Failed to load report: ' + error.message);
            } finally {
                showLoading(false, '#serviceReportForm');
            }
        }

        function setDropdownValue(selector, value) {
            if(!value) return;

            const $dropdown = $(selector);
            const $options = $dropdown.find('option');

            let $option = $options.filter((i, el) => $(el).text().trim() === value.trim());

            if($option.length === 0) {
                $option = $options.filter((i, el) => $(el).text().includes(value));
            }

            if($option.length > 0) {
                $option.prop('selected', true);
            } else {
                console.warn(`Option not found in ${selector} for value:`, value);
            }
        }


        //delete process
        async function deleteReport(reportId) {
            if(!confirm('Are you sure you want to delete this report?\nThis action cannot be undone')) return;

            try {
                showLoading(true, '#serviceReportListModal .modal-body');
                await callServiceAPI('delete', null, reportId);
                showAlert('success', 'Report deleted successfully');
                await loadServiceReports();
            } catch(error) {
                showAlert('danger', error.message);
            } finally {
                showLoading(false, '#serviceReportListModal .modal-body');
            }
        }


        async function loadServiceReports() {
            try {
                showLoading(true, '#serviceReportListModal .modal-body');

                const response = await callServiceAPI('getAll');

                if(!response.success || !response.data) {
                    throw new Error(response.message || 'No service reports found');
                }

                const $tbody = $('#serviceReportListModal tbody').empty();

                response.data.forEach(report => {
                    let serviceTypes = 'N/A';

                    if(report.Service_Types && Array.isArray(report.Service_Types)) {
                        serviceTypes = report.Service_Types.join(', ');
                    } else if(typeof report.Service_Types === 'string') {
                        serviceTypes = report.Service_Types;
                    }

                    const dateIn = report.Date_In ? new Date(report.Date_In).toLocaleDateString() : 'N/A';
                    const statusBadge = report.Status === 'Completed' ? 
                        '<span class="badge badge-success">Completed</span>' : 
                        '<span class="badge badge-warning">Pending</span>';

                    const totalAmount = parseFloat(report.Total_Amount || 0);

                    $tbody.append(`
                        <tr>
                            <td>${report.ReportID}</td>
                            <td>${report.CustomerName}</td>
                            <td>${report.ApplianceName}</td>
                            <td>${serviceTypes}</td>
                            <td>${dateIn}</td>
                            <td>${statusBadge}</td>
                            <td>${totalAmount.toFixed(2)}</td>
                            <td class="actions-col">
                                <a href="#" class="edit-report" data-id="${report.ReportID}">
                                    <i class="material-icons text-primary">edit</i>
                                </a>
                                <a href="#" class="delete-report" data-id="${report.ReportID}">
                                    <i class="material-icons text-danger">delete</i>
                                </a>
                            </td>
                        </tr>
                    `);
                });

                $('#report-badge').toggle(response.data.length > 0);

                $('.edit-report').off('click').on('click', function(e) {
                    e.preventDefault();
                    loadReportForEditing($(this).data('id'));
                });

                $('.delete-report').off('click').on('click', function(e) {
                    e.preventDefault();
                    deleteReport($(this).data('id'));
                });

            } catch(error) {
                console.error("Failed to load service reports: ", error);
                showAlert('danger', 'Failed to load service reports: ' + error.message);
            } finally {
                showLoading(false, '#serviceReportListModal .modal-body');
            } 
        }

        function addPartRow(partData = {}) {
            let newRow;

            if($('#parts-container .parts-row').length === 0) {
                newRow = $(`
                     <div class="row mb-2 align-items-center g-2 parts-row">
                        <div class="col-md-3 pe-1">
                            <select class="form-control part-select" name="part_used[]">
                                <option value="">Select Part</option>
                            </select>
                        </div>
                        <div class="col-md-2 px-1">
                            <input type="number" class="form-control quantity-input" name="quantity[]" placeholder="Quantity" min="1">
                        </div>
                        <div class="col-md-2 px-1">
                            <input type="number" class="form-control amount-input" name="amount[]" placeholder="Amount" readonly>
                        </div>
                        <div class="col-md-1 px-1 d-flex justify-content-end align-items-center">
                            <button type="button" class="btn btn-danger remove-part d-flex align-items-center justify-content-center" style="display:none;">
                                <span class="material-icons" style="font-size: 1.2em;">delete</span>
                            </button>
                        </div>
                    </div>
                `);
            } else {
                newRow = $('.parts-row').first().clone(true, true);
                newRow.find('select').val('');
                newRow.find('input').val('');
                newRow.find('.remove-part').show();
           
                $('#parts-container').append(newRow);
                updateRemoveButtons();

                return newRow;
            }
        }
        
        function removePartRow() {
            if($('.parts-row').length > 1) {
                $(this).closest('.parts-row').remove();
                updateRemoveButtons();
                calculateTotals();
            }
        }

        function updateRemoveButtons() {
            const rows = $('#parts-container .parts-row');
            rows.find('.remove-part').toggle(rows.length > 1);
        }

        
        function updatePartsDetails(row) {
            const selectedOption = row.find('.part-select option:selected');
            const price = parseFloat(selectedOption.data('price')) || 0;
            const quantity = parseFloat(row.find('.quantity-input').val()) || 0;
            const amount = price * quantity;

            const optionText = selectedOption.text();
            const stockMatch = optionText.match(/\((\d+) available\)/);
            const availableStock = stockMatch ? parseInt(stockMatch[1]) : 0;

            if(selectedOption.val() && quantity > 0) {
                if(quantity > availableStock) {
                    showAlert('warning', `Quantity exceeds available stock (${availableStock})`);
                    row.find('.quantity-input').val(availableStock);
                    return;
                } 
            }
            row.find('.amount-input').val(amount.toFixed(2));
            calculateTotals();
        }

        
        function calculateTotals() {
            const laborCharge = parseFloat($('#labor-amount').val()) || 0;
            const deliveryCharge = parseFloat($('#pullout-delivery').val()) || 0;
            const serviceCharge = calculateServiceCharge();
            const partsTotal = calculatePartsTotal();

            const grandTotal = (
                parseFloat(laborCharge.toFixed(2)) + 
                parseFloat(deliveryCharge.toFixed(2)) +
                parseFloat(serviceCharge.toFixed(2)) +
                parseFloat(partsTotal.toFixed(2))
            ).toFixed(2);

            $('input[name="parts_charge"]').val(partsTotal.toFixed(2));
            $('#total-serviceCharge').val(serviceCharge.toFixed(2));
            $('#total-amount').val(grandTotal);
            $('#total-amount-2').val(grandTotal);
        }


        function calculateServiceCharge() {
            const servicePrices = {
                installation: 500,
                repair: 300,
                cleaning: 200,
                checkup: 150
            };

            let total = 0;

            if($('#installation').is(':checked')) total += servicePrices.installation;
            if($('#repair').is(':checked')) total += servicePrices.repair;
            if($('#cleaning').is(':checked'))total+= servicePrices.cleaning;
            if($('#checkup').is(':checked')) total += servicePrices.checkup;

            return parseFloat(total.toFixed(2));
        }


        function calculatePartsTotal() {
            let total = 0;

            $('.parts-row').each(function() {
                const quantity = parseFloat($(this).find('.quantity-input').val()) || 0;
                const price = parseFloat($(this).find('.part-select option:selected').data('price')) || 0;
                const amount = quantity * price;

                $(this).find('.amount-input').val(amount.toFixed(2));
                total += amount;
            });

            return parseFloat(total.toFixed(2));
        }


        function formatDateForInput(dateString) {
            if(!dateString) return '';

            if(dateString.includes('-')) {
                return dateString;
            }

            const parts = dateString.split('/');
            if(parts.length === 3) {
                return `${parts[2]}-${parts[0].padStart(2, '0')}-${parts[1].padStart(2, '0')}`;
            }
            return dateString;
        }
    

        function resetForm() {
            $('#serviceReportForm')[0].reset();
            
            const $firstRow = $('#parts-container .parts-row').first();
            $firstRow.find('select').val('');
            $firstRow.find('input').val('');
                if($('#parts-container .parts-row').length > 1) {
                    $('#parts-container .parts-row:not(:first)').remove();
                }

            $('.staff-select').val('');
            $('input[type="checkbox"]').prop('checked', false);
            $('#report_id').val('');
            calculateTotals();
            updateRemoveButtons();
        }


        function showAlert(type, message) {
            $('.alert-notification').remove();
            const alertHtml = `
                <div class="alert-notification alert alert-${type} alert-disimissible fade show">
                    ${message}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            `;
            $('body').prepend(alertHtml);
            setTimeout(() => $('.alert-notification').alert('close'), 5000);
        }


        function showLoading(show, element) {
            const $element = $(element);
            if(show) {
                $element.addClass('loading');
                $element.append('<div class="loading-overlay"><div class="spinner-border"></div></div>');
            } else {
                $element.removeClass('loading');
                $element.find('.loading-overlay').remove();
            }
        }


        function validateForm() {
            if(!$('#customer-select').val()) {
                showAlert('danger', 'Please select a customer');
                return false;
            }

            if(!$('#appliance-select').val()) {
                showAlert('danger', 'Please select an appliance');
                return false;
            }

            if(!$('select[name="status"]').val()) {
                showAlert('danger', 'Please select a status');
                return false;
            }

            //if(!validateDates()) return false; - UNCOMMENT IF WORKIN NA

            return true;
        }

        function isPartAlreadyUsed(partId, currentSelect) {
            let used = false;
                $('.part-select').each(function() {
                if(this === currentSelect[0]) return true;

                if($(this).val() === partId && $(this).val() !== '') {
                        used = true;
                        return false;
                }
            });
            return used;
        }
    </script>

</body>

</html>