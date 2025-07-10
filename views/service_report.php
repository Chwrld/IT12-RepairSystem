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
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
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
                                                <input type="text" class="form-control" name="dop">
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
                                                        <input class="form-check-input" type="checkbox" name="installation" id="installation" value="1">
                                                        <label class="form-check-label" for="installation">Installation</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="repair" id="repair" value="1">
                                                        <label class="form-check-label" for="repair">Repair</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="cleaning" id="cleaning" value="1">
                                                        <label class="form-check-label" for="cleaning">Cleaning</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="checkup" id="checkup" value="1">
                                                        <label class="form-check-label" for="checkup">Check-Up</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Total Amount and Date Repaired Row -->
                                        <div class="row mb-2">
                                            <div class="col-md-8 pe-1">
                                                <label>Total Amount</label>
                                                <div class="input-group mb-0">
                                                    <span class="input-group-text">₱</span>
                                                    <input type="text" class="form-control" name="total_amount" disabled>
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
                                                <textarea class="form-control" name="complaint" rows="2"></textarea>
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
                                                <input type="text" class="form-control" name="labor" readonly>
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Pull-Out Delivery:</label>
                                                <input type="text" class="form-control" name="pullout_delivery" id="pullout-delivery" value="0" min="0" step="0.01" readonly>
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Total:</label>
                                                <input type="text" class="form-control" name="total_amount" id="total-amount" readonly>
                                            </div>
                                            <div class="col-md-3 ps-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Parts Charge:</label>
                                                <input type="text" class="form-control" name="parts_charge" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-4"></div>
                                        <!-- Signature Fields Row -->
                                        <div class="row mb-2">
                                                    <!--<select class="form-control part-select" name="part_used[]">
                                                        <option value="">Select Part</option>
                                                    </select>-->

                                            <div class="col-md-3 pe-1 d-flex flex-column justify-content-end">
                                                <!--<input type="text" class="form-control" name="receptionist" placeholder="Receptionist">-->
                                                <select name="receptionist" id="receptionist-select" class="form-control staff-select">
                                                    <option value="">Receptionist</option>
                                                </select>
                                                
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <!--<input type="text" class="form-control" name="supervisor" placeholder="Supervisor">-->
                                                <select name="manager" id="manager-select" class="form-control staff-select">
                                                    <option value="">Manager</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <!--<input type="text" class="form-control" name="technician" placeholder="Technician">-->
                                                <select name="technician" id="technician-select" class="form-control staff-select">
                                                    <option value="">Technician</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 ps-1 d-flex flex-column justify-content-end">
                                                <!--<input type="text" class="form-control" name="released_by" placeholder="Released By:">-->
                                                <select name="released_by" id="released-by-select" class="form-control staff-select">
                                                    <option value="">Released By</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4" style="gap: 1rem;">
                                            <button type="button" class="btn btn-secondary px-4">Cancel</button>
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
        $(document).ready(function() {
            // Toggle Sidebar
            $(".xp-menubar").on('click', function() {
                $("#sidebar").toggleClass('active');
                $("#content").toggleClass('active');
            });

            // Parts Management
            function updateRemoveButtons() {
                var rows = $('#parts-container .parts-row');
                if (rows.length > 1) {
                    rows.find('.remove-part').show();
                } else {
                    rows.find('.remove-part').hide();
                }
            }
            $(document).on('click', '#add-part', function() {
                var newRow = $('.parts-row').first().clone();
                newRow.find('select').val('');
                newRow.find('input').val('');
                newRow.find('.remove-part').show();
                $('#parts-container').append(newRow);
                updateRemoveButtons();
            });
            $(document).on('click', '.remove-part', function() {
                if ($('.parts-row').length > 1) {
                    $(this).closest('.parts-row').remove();
                    updateRemoveButtons();
                }
            });
            $(document).ready(function() {
                updateRemoveButtons();
            });
            // Show badge if there are service reports in the list (front-end only)
            var reportCount = $('#serviceReportListModal tbody tr').length;
            if (reportCount > 0) {
                $('#report-badge').show();
            } else {
                $('#report-badge').hide();
            }
        });
    </script>

    <script type="text/javascript">
        const SERVICES_API_URL = '../../RepairSystem/backend/api/service_api.php';
        const PARTS_API_URL = '../../RepairSystem/backend/api/parts_api.php';
        const CUSTOMER_APPLIANCE_API_URL = '../../RepairSystem/backend/api/customer&appliance_api.php';
        const STAFF_URL_API = '../../RepairSystem/backend/api/staff_api.php';

         // Toggle Sidebar
            $(".xp-menubar").on('click', function() {
                $("#sidebar").toggleClass('active');
                $("#content").toggleClass('active');
            });


        function showAlert(type, message) {
            $('.alert-notification').remove();

            const alertHtml = `
                <div class="alert-notification alert alert-${type} alert-dismissible fade show">
                    ${message}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            `;

            $('body').prepend(alertHtml);

            setTimeout(() => {
                $('.alert-notification').alert('close');
            }, 5000);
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


        $(document).ready(function() {
            //initialize form
            initServiceForm();

            //load data for dropdowns
            loadCustomersDropdown();
            loadAppliancesDropDown();
            loadStaffDropDown();
            loadPartsDropdown();

            //modal event
            $('#serviceReportListModal').on('show.bs.modal', loadServiceReports);
         });

         
            //form initialization
            function initServiceForm() {
                //parts management
                $(document).on('click', '#add-part', addPartRow);
                $(document).on('click', '.remove-part', removePartRow);
                $(document).on('change', '.part-select', updatePartDetails);
                $(document).on('input', '.quantity-input', calculateTotals);

                //service type checkboxes
                $('input[name="installation"], input[name="repair"], ' + 
                    'input[name="cleaning"], input[name="checkup"]').change(calculateTotals);

                //form submission
                $('#serviceReportForm').submit(function(e) {
                    if(!validateForm()) return false;
                    handleFormSubmit(e);
                });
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

                if(!$('#date-in').val()) {
                    showAlert('danger', 'Please select a date in');
                    return false;
                }

                if(!$('select[name="status"]').val()) {
                    showAlert('danger', 'Please select a status');
                    return false;
                }
                return true;
            }


            function loadCustomersDropdown() {
                showLoading(true, '.customer-select');
                $.ajax({
                    url: CUSTOMER_APPLIANCE_API_URL + '?action=getAllCustomers',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success && Array.isArray(response.data)) {
                            const $dropdown = $('.customer-select');
                            $dropdown.empty().append('<option value="">Select Customer</option>');

                            response.data.forEach(customer => {
                                $dropdown.append(
                                    $('<option></option>')
                                    .val(customer.CustomerID)
                                    .text(`${customer.First_name} ${customer.Last_name}`)
                                );
                            });
                        } else {
                            console.error('Invalid customers response:', response);
                            showAlert('danger', 'Failed to load customers');
                        }
                    },
                    error: function(xhr) {
                        showAlert('danger', 'Error loading customers: ' + xhr.statusText);
                    },
                    complete: function() {
                        showLoading(false, '.customer-select');
                    }
                });
            }

        
            function loadAppliancesDropDown() {
                showLoading(true, '.appliance-select');
                $.ajax({
                    url: CUSTOMER_APPLIANCE_API_URL + '?action=getAllAppliances',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success && Array.isArray(response.data)) {
                            const $dropdown = $('.appliance-select');
                            $dropdown.empty().append('<option value="">Select Appliances</option>');

                            response.data.forEach(appliance => {
                                $dropdown.append(
                                    $('<option></option>')
                                    .val(appliance.ApplianceID)
                                    .text(`${appliance.Part_No} (${appliance.Category})`)
                                );
                            });
                        } else {
                            console.error('Invalid appliances response:', response);
                            showAlert('danger', 'Failed to load appliances');
                        }
                    },
                    error: function(xhr) {
                        showAlert('danger', 'Error loading appliances: ' + xhr.statusText);
                    },
                    complete: function() {
                        showLoading(false, '.appliance.select');
                    }
                });
            }


            function loadStaffDropDown() {
                showLoading(true, '.staff-select');
                $.ajax({
                    url: STAFF_URL_API + '?action=getAllStaffs',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success && Array.isArray(response.data)) {
                            const $dropdown = $('.staff-select');
                            $dropdown.empty().append('<option value="">Select Staff</option>');

                            response.data.forEach(staff => {
                                $dropdown.append(
                                    $('<option></option>')
                                    .val(staff.StaffID)
                                    .text(`${staff.Fullname} (${staff.Role})`)
                                );
                            });
                        }  else {
                            console.error('Invalid parts response:', response);
                            showAlert('danger', 'Failed to load parts');
                        }
                    },
                     error: function(xhr) {
                        showAlert('danger', 'Error loading parts: ' + xhr.statusText);
                    },
                    complete: function() {
                        showLoading(false, '.staff-select');
                    }
                });
            }


            function loadPartsDropdown() {
                showLoading(true, '.part-select');
                $.ajax({
                    url: PARTS_API_URL + '?action=getAllParts',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success && Array.isArray(response.data)) {
                            const $dropdown = $('.part-select');
                            $dropdown.empty().append('<option value="">Select Part</option>');

                            response.data.forEach(part => {
                                $dropdown.append(
                                    $('<option></option>')
                                    .val(part.PartID)
                                    .text(`${part.Part_No} (${part.Quantity}) available`)
                                    .data('price', part.Price)
                                );
                            });
                        } else {
                            console.error('Invalid customers response:', response);
                            showAlert('danger', 'Failed to load parts');
                        }
                    },
                    error: function(xhr) {
                        showAlert('danger', 'Error loading parts: ' + xhr.statusText);
                    },
                    complete: function() {
                        showLoading(false, '.part-select');
                    }
                });
            }


            function loadServiceReports() {
                showLoading(true, '#serviceReportListModal .modal-body');
                $.ajax({
                    url: SERVICES_API_URL + '?action=getAllServiceReports',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success) {
                            const $tbody = $('#serviceReportListModal tbody');
                            $tbody.empty();

                            if(response.data.length === 0) {
                                $tbody.append('<tr><td colspan="8">No service reports found</td></tr>');
                                return;
                            }

                            response.data.forEach(report => {
                                const $row = $(`
                                        <tr>
                                            <td>${report.ReportID}</td>
                                            <td>${report.CustomerName || 'N/A'}</td>
                                            <td>${report.ApplianceName || 'N/A'}</td>
                                            <td>${report.service_types || 'N/A'}</td>
                                            <td>${report.Date_In || 'N/A'}</td>
                                            <td>
                                                <span class="badge ${report.Status === 'Completed' ? 'badge-success' : 'badge-warning'}">
                                                    ${report.Status || 'N/A'}
                                                </span>
                                            </td>
                                            <td>₱${parseFloat(report.Total_Cost || 0).toFixed(2)}</td>
                                            <td class=""actions-col>
                                                <a href="#" class="edit-report" data-id="${report.ReportID}">
                                                    <i class="material-icons text-primary">edit</i>
                                                </a>
                                                <a href="#" class="delete-report" data-id="${report.ReportID}">
                                                    <i class="material-icons text-danger">delete</i>
                                                </a>
                                            </td>
                                        </tr>
                                `);
                                $tbody.append($row);
                            });

                            //initalize edit/delete handlers
                            $('.edit-report').click(function(e) {
                                e.preventDefault();
                                const reportId = $(this).data('id');
                                loadReportForEditing(reportId);
                            });

                            $('.delete-report').click(function(e) {
                                e.preventDefault();
                                const reportId = $(this).data('id');
                                deleteReport(reportId);
                            });
                        } else {
                            console.error('Invalid parts response:', response);
                            showAlert('danger', 'Failed to load reports');
                        }
                    },
                     error: function(xhr) {
                        showAlert('danger', 'Error loading reports: ' + xhr.statusText);
                    },
                    complete: function() {
                        showLoading(false, '#serviceReportListModal .modal-body');
                    } 
                });
            }

            //load report data for editing
            function loadReportForEditing(reportId) {
                showLoading(true, '#serviceReportForm');
                $.ajax({
                    url: SERVICES_API_URL + '?action=getServiceReports&id=' + reportId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success) {
                            const report = response.data;

                            //fill basic form fields
                            $('#customer-select').val(report.CustomerID);
                            $('#appliance-select').val(report.ApplianceID);
                            $('#date-in').val(formatDateForInput(report.Date_In));
                            $('select[name="status"]').val(report.Status);
                            $('input[name="dealer"]').val(report.Dealer || '');
                            $('input[name="date_pulled_out"]').val(formatDateForInput(report.Date_pulled_out));
                            $('input[name="findings"]').val(report.Findings || '');
                            $('textarea[name="complaint"]').val(report.Complaint || '');
                            $('input[name="date_repaired"]').val(formatDateForInput(report.Date_Repaired));
                            $('input[name="date_delivered"]').val(formatDateForInput(report.Date_Delivered));

                            //set service type checkbox
                            $('#installation').prop('checked', report.installation || false);
                            $('#repair').prop('checked', report.repair || false);
                            $('#cleaning').prop('checked', report.cleaning || false);
                            $('#checkup').prop('checked', report.checkup || false);
                            $('#field').prop('checked', report.Location === 'Field');
                            $('#out_wty').prop('checked', report.out_wty || false);

                            //fill parts used
                            $('#parts-container').empty();
                            if(report.parts_used && report.parts_used.length > 0) {
                                report.parts_used.forEach(part => {
                                    addPartRow();
                                    const $lastRow = $('#parts-container .parts-row').last();
                                    $lastRow.find('.part-select').val(part.PartID);
                                    $lastRow.find('.quantity-input').val(part.Quantity);
                                    $lastRow.find('.amount-input').val(part.Price * part.Quantity);
                                });
                            } else {
                                addPartRow();
                            }

                            //set staff selections
                            $('select[name="receptionist"]').val(report.StaffID || '');
                            $('select[name="manager"]').val(report.StaffID || '');
                            $('select[name="technician"]').val(report.StaffID || '');
                            $('select[name="released_by"]').val(report.StaffID || '');

                            //hidden field for report ID if updating
                            if($('#report_id').lenght === 0) {
                                $('#serviceReportForm').append('<input type="hidden" name="report_id" id="report_id">');
                            }
                            $('#report_id').val(reportId);

                            calculateTotals();

                            $('#serviceReportListModal').modal('hide');

                            $('html, body').animate({
                                scrollTop: $('#serviceReportForm').offset().top
                            }, 500);
                        
                        } else {
                            showAlert('danger', response?.message || 'Failed to load report');
                        }
                    },
                    complete: function() {
                        showLoading(false, '#serviceReportForm');
                    }
                });
            }


            function handleFormSubmit(e) {
                e.preventDefault();
                const $form = $('#serviceReportForm');
                showLoading(true, $form);

                const formData = {
                    customer_id: $('#customer-select').val(),
                    appliance_id: $('#appliance-select').val(),
                    staff_id: $('#staff-select').val(),
                    date_in: $('#date-in').val(),
                    status: $('select[name="status"]').val(),
                    dealer: $('input[name="dealer"]').val(),
                    date_pulled_out: $('input[name="date_pulled_out"]').val(),
                    location: $('input[name="field"]').is(':checked') ? 'Field' : 'Shop',
                    complaint: $('textarea[name="complaint"]').val(),
                    total_cost: $('input[name="total_amount"]').val(),
                    date_repaired: $('input[name="date_repaired"]').val(),
                    date_delivered: $('input[name="date_delivered"]').val(),
                    installation: $('#installation').is(':checked'),
                    repair: $('#repair').is(':checked'),
                    cleaning: $('#cleaning').is(':checked'),
                    checkup: $('#checkup').is(':checked'),
                    findings: $('input[name="findings"]').val(),
                    out_wty: $('input[name="out_wty"]').is(':checked'),
                    parts_used: []
                };

                $('.parts-row').each(function() {
                    const partId = $(this).finc('.part-select').val();
                    const quantity = parseFloat($(this).find('.quantity-input').val());

                    if(partId && quantity > 0) {
                        const price = $(this).find('.part-select option:selected').data('price') || 0;
                        formData.parts_used.push({
                            part_id: partId,
                            quantity: quantity,
                            price: price
                        });
                    }
                });

                //determine if creating or updating
                const reportId = $('#report_id').val();
                const url = SERVICES_API_URL + (reportId ? '?action=updateServiceReport&id=' + reportId : '?action=createServiceReport');
                const method = reportId ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    type: method,
                    contentType: 'application/json',
                    data: JSON.stringify(formData),
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success) {
                            showAlert('success', reportId ? 'Report updated successfully' : 'Report created successfully');
                            resetForm();

                           if($('#serviceReportListModal').hasClass('show')) {
                                loadServiceReports();
                            }
                        } else {
                            showAlert('danger', response?.message || 'Operation failed');
                        }
                    },
                    error: function(xhr) {
                        showAlert('danger', 'Error: ' + (xhr.responseJSON?.message || xhr.statusText));
                    },
                    complete: function() {
                        showLoading(false, $form);
                    }
                });
            }


            function deleteReport(reportId) {
                if(!confirm('Are you sure you want to delete this report? This action cannot be undone.')) return;

                showLoading(true, '#serviceReportListModal .modal-body');
                $.ajax({
                    url: SERVICES_API_URL + '?action=deleteServiceReport&id=' + reportId,
                    type: 'DELETE',
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success) {
                            showAlert('success', 'Report deleted successfully');
                            loadServiceReports();
                        } else {
                            showAlert('danger', response?.message || 'Delete failed');
                        }
                    },
                    error: function(xhr) {
                        showAlert('danger', 'Error: ' + (xhr.responseJSON?.message || xhr.statusText));
                    },
                    complete: function() {
                        showLoading(false, '#serviceReportListModal .modal-body');
                    }
                });
            }


            function formatDateForInput(dateString) {
                if (!dateString) return '';
                //convert from mm/dd/yyyy to yyyy-mm-dd
                const parts = dateString.split('/');
                if (parts.length === 3) {
                    return `${parts[2]}-${parts[0].padStart(2, '0')}-${parts[1].padStart(2, '0')}`;
                }
                return dateString; //return as-is if format doesn't match
            }


            function resetForm() {
                $('#serviceReportForm')[0].reset();
                $('#parts-container').empty();
                addPartRow();
                $('.staff-select').val('');
                $('input[type="checkbox"]').prop('checked', false);
                calculateTotals();
            }

            function addPartRow() {
                const newRow = $('.parts-row').first().clone();
                newRow.find('select').val('');
                newRow.find('input').val('');
                newRow.find('.remove-part').show();
                $('#parts-container').append(newRow);
                updateRemoveButtons();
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


            function updatePartDetails() {
                const selectedOption = $(this).find('option:selected');
                const price = selectedOption.data('price') || 0;
                const row = $(this).closest('.parts-row');
                
                row.find('.amount-input').val(price.toFixed(2));
                calculateTotals();
            }

            //calculate functions
            function calculateTotals() {
                let partsTotal = 0;
                
                // Calculate parts total
                $('.parts-row').each(function() {
                    const quantity = parseFloat($(this).find('.quantity-input').val()) || 0;
                    const price = parseFloat($(this).find('.part-select option:selected').data('price')) || 0;
                    const amount = quantity * price;
                    
                    $(this).find('.amount-input').val(amount.toFixed(2));
                    partsTotal += amount;
                });
                
                // Calculate service charges
                let serviceCharge = 0;
                if($('#installation').is(':checked')) serviceCharge += 1;
                if($('#repair').is(':checked')) serviceCharge += 1;
                if($('#cleaning').is(':checked')) serviceCharge += 1;
                if($('#checkup').is(':checked')) serviceCharge += 1;
                
                // Get delivery charge
                const deliveryCharge = parseFloat($('input[name="pullout_delivery"]').val()) || 0;
                
                // Calculate grand total
                const grandTotal = partsTotal + serviceCharge + deliveryCharge;
                
                // Update display fields
                $('input[name="parts_charge"]').val(partsTotal.toFixed(2));
                $('input[name="labor"]').val(serviceCharge.toFixed(2));
                $('input[name="pullout_delivery"]').val(deliveryCharge.toFixed(2));
                $('input[name="total-amount"]').val(grandTotal.toFixed(2));
            }
            

            //report list functions
            function loadServiceReports() {
                $.ajax({
                    url: SERVICES_API_URL + '?action=getAllServiceReports',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success) {
                            renderServiceReports(response.data || []);
                        } else {
                            showAlert('danger', response?.message || 'Failed to load reports');
                        }
                    }
                });
            }

            function renderServiceReports(reports) {
                const $tbody = $('#serviceReportListModal tbody');
                $tbody.empty();

                if(reports.length === 0) {
                    $tbody.append('<tr><td colspan="8">No service reports found</td></tr>');
                    return;
                }

                reports.forEach(report => {
                    $tbody.append(`
                        <tr>
                            <td>${report.ReportID}</td>
                            <td>${report.CustomerName || report.CustomerID}</td>
                            <td>${report.ApplianceName || report.ApplianceID}</td>
                            <td>${report.service_types || 'N/A'}</td>
                            <td>${report.Date_In}</td>
                            <td>${report.Status}</td>
                            <td>₱${parseFloat(report.Total_Cost || 0).toFixed(2)}</td>
                            <td class="actions-col">
                                <a href="#" class="edit-report" data-id="${report.ReportID}" data-toggle="modal" data-target="#editReportModal">
                                    <i class="material-icons text-primary">edit</i>
                                </a>
                                <a href="#" class="delete-report" data-id="${report.ReportID}">
                                    <i class="material-icons text-danger">delete</i>
                                </a>
                            </td>
                        </tr>
                    `);
                });
            }

    </script>

</body>

</html>