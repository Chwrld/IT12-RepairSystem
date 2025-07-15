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
                                                <input type="number" class="form-control" name="pullout_delivery" id="pullout-delivery" value="0" min="0" step="1.00">
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Total:</label>
                                                <input type="text" class="form-control" name="total_amount" id="total-amount-2" readonly>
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
       /* $(document).ready(function() {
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
        });*/
    </script>

    <script type="text/javascript">
        const API_BASE_URL = '../../RepairSystem/backend/api/';
        const CUSTOMER_APPLIANCE_API_URL = API_BASE_URL + 'customer_appliance_api.php';
        const PARTS_API_URL = API_BASE_URL + 'parts_api.php';
        const SERVICES_API_URL = API_BASE_URL + 'service_api.php';
        const STAFF_API_URL = API_BASE_URL + 'staff_api.php';

        $(document).ready(function() {
            initializeServiceReport();
        });


        async function initializeServiceReport() {
            try {
                bindEventHandlers();
                await loadInitialData();
                initializeDateFields();
            } catch(error) {
                console.error("Initialization failed:", error);
                showAlert('danger', 'Failed to initialize application');
            }
        }


        function bindEventHandlers() {
            $(".xp-menubar").on('click', function() {
                $("#sidebar").toggleClass('active');
                $("#content").toggleClass('active');
            });

            $('#serviceReportForm').on('submit', handleFormSubmit);

            $(document).on('click', '#add-part', addPartRow);
            $(document).on('click', '.remove-part', removePartRow);

            $(document).on('change', '.part-select', function() {
                updatePartsDetails.call(this);
                calculateTotals();
            });

            $(document).on('input', '.quantity-input', function() {
                updatePartsDetails.call(this);
                calculateTotals();
            });

            $('#serviceReportListModal').on('show.bs.modal', loadServiceReports);
            $('#cancel-button').click(resetForm);
        }


        async function callServiceAPI(action, data = null, id = null) {
            try {
                let url = `${SERVICES_API_URL}?action=${action}`;
                if(id) url += `&id=${encodeURIComponent(id)}`;

                const config = {
                    url: url,
                    method: data ? 'POST' : 'GET',
                    contentType: 'application/json',
                    dataType: 'json',
                    data: data ? JSON.stringify(data) : null
                };

                const response = await $.ajax(config);

                if(!response || !response.success) {
                    throw new Error(response?.message || `API ${action} failed`);
            }
             return response.data;

            } catch(error) {
                console.error(`${action} Error:`, error);
                let errorMsg = error.responseJSON?.message || error.statusText || 'API request failed';
                throw new Error(errorMsg);
            }
        }


        async function handleFormSubmit(e) {
            e.preventDefault();

            try {
                showLoading(true, '#serviceReportForm');

                const formData = gatherFormData();
                const reportId = $('#report_id').val();

                if(reportId) {
                    await updateServiceReport(reportId, formData);
                    showAlert('success', 'Report updated successfully');
                } else {
                    const result = await createServiceReport(formData);
                    showAlert('success', 'New report created successfully');

                    $('#report_id').val(result.report_id);
                }

                await loadServiceReports();

            } catch(error) {
                showAlert('danger', error.message);
                console.error('Form submission error:', error);
            } finally {
                showLoading(false, '#serviceReportForm');
            }
        }


        function gatherFormData() {
            const formData = {
                customer_id: parseInt($('#customer-select').val()),
                appliance_id: parseInt($('#appliance-select').val()),
                date_in: $('#date-in').val(),
                status: $('select[name="status"]').val(),
                dealer: $('input[name="dealer"]').val() || null,
                date_pulled_out: $('input[name="date_pulled_out"]').val() || null,
                location: $('input[name="field"]').is(':checked') ? 'Field' : 'Shop',
                complaint: $('textarea[name="complaint"]').val() || null,
                total_cost: parseFloat($('#total-amount').val()) || 0,
                date_repaired: $('input[name="date_repaired"]').val() || null,
                date_delivered: $('input[name="date_delivered"]').val() || null,
                installation: $('#installation').is(':checked'),
                repair: $('#repair').is(':checked'),
                cleaning: $('#cleaning').is(':checked'),
                checkup: $('#checkup').is(':checked'),
                findings: $('input[name="findings"]').val() || null,
                out_wty: $('input[name="out_wty"]').is(':checked'),
                parts_used: []
            };

            const requiredFields = ['customer_id', 'appliance_id', 'date_in', 'status'];
            const missingFields = requiredFields.filter(field => !formData[field]);

            if(missingFields.length > 0) {
                throw new Error(`Missing required fields: ${missingFields.join(', ')}`);
            }

            $('.parts-row').each(function() {
                const partId = $(this).find('.part-select').val();
                const quantity = parseFloat($(this).find('.quantity-input').val()) || 0;

                if(partId && quantity > 0) {
                    const price = $(this).find('.part-select option:selected').data('price') || 0;
                        formData.parts_used.push({
                            part_id: parseInt(partId),
                            quantity: quantity,
                            price: price
                        });
                }
            });

            return formData;
        }


        async function createServiceReport(formData) {
            return await callServiceAPI('createServiceReport', formData);
        }

        async function updateServiceReport(id, formData) {
            return await callServiceAPI('updateServiceReport', formData, id);
        }

        async function deleteReport(reportId) {
            if(!confirm('Are you sure you want to delete this report')) return;

            try {
                showLoading(true, '#serviceReportListModal .modal-body');
                await callServiceAPI('deleteServiceReport', null, reportId);

                showAlert('success', 'Report deleted successfully');
                await loadServiceReports();
            } catch(error) {
                showAlert('danger', error.message);
            } finally {
                showLoading(false, '#serviceReportListModal .modal-body');
            }
        }


        async function loadInitialData() {
            try {
                await Promise.all([
                    loadDropdown('customer', '.customer-select'),
                    loadDropdown('appliance', '.appliance-select'),
                    loadDropdown('parts', '.part-select'),
                    loadDropdown('staff', '.staff-select')
                ]);
            } catch(error) {
                console.error("Failed to load initial data:", error);
                showAlert('danger', 'Failed to load initial data');
            }
        }


        async function loadDropdown(type, selector) {
            try {
                let url, transformFn;

                switch(type) {
                    case 'customer':
                            url = CUSTOMER_APPLIANCE_API_URL + '?action=getAllCustomers';
                            transformFn = item => ({value: item.CustomerID, text: `${item.FullName}`});

                        break;


                    case 'appliance':
                            url = CUSTOMER_APPLIANCE_API_URL + '?action=getAllAppliances';
                            transformFn = item => ({value: item.ApplianceID, text: `${item.Brand} (${item.Category})`});

                        break;

                    
                    case 'parts':
                        url = PARTS_API_URL + '?action=getAllParts';
                        transformFn = item => ({
                            value : item.PartID,
                            text: `${item.Part_No} (${item.Quantity_Stock} available) - ₱${item.Price}`,
                            price: item.Price
                        });

                        break;


                    case 'staff':
                        url = STAFF_API_URL + '?action=getAllStaffs';
                        transformFn = item => ({value: item.StaffID, text: `${item.Fullname} (${item.Role})`});
                        
                        break;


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

                    const $dropdown = $(selector).empty().append(`<option value="">Select ${type}</option>`);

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

            } catch(error) {
                console.error(`Error loading ${type}:`, error);
                showAlert('danger', `Error loading ${type}: ${error.statusText || 'Unknown error'}`);
            }
        }


        async function loadServiceReports() {
            try {
                showLoading(true, '#serviceReportListModal .modal-body');
                const reports = await callServiceAPI('getAllServiceReports');

                renderServiceReports(reports);
            } catch(error) {
                showAlert('danger', error.message);
            } finally {
                showLoading(false, '#serviceReportListModal .modal-body');
            }
        }


        function renderServiceReports(reports) { 
            const $tbody = $('#serviceReportListModal tbody').empty();

            if(!reports || reports.length === 0) {
                $tbody.append('<tr><td colspan="8">No service reports found</td></tr>');
                return;
            }

            reports.forEach(report => {
                $tbody.append(`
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

            //bind edit/delete handlers
            $('.edit-report').off('click').on('click', async function(e) {
                e.preventDefault();
                await loadReportForEditing($(this).data('id'));
            });

            $('.delete-report').off('click').on('click', async function(e) {
                e.preventDefault();
                await deleteReport($(this).data('id'));
            });
        }


        async function loadReportForEditing(reportId) {
            try {
                showLoading(true, '#serviceReportForm');
                const report = await callServiceAPI('getServiceReport', null, reportId);

                $('#customer-select').val(report.CustomerID);
                $('#appliance-select').val(report.ApplianceID);
                $('#date-in').val(formatDateForInput(report.Date_In) || '');
                $('select[name="status"]').val(report.Status);
                $('input[name="dealer"]').val(report.Dealer || '');
                $('input[name="date_pulled_out"]').val(formatDateForInput(report.Date_pulled_out));
                $('input[name="findings"]').val(report.Findings || '');
                $('textarea[name="complaint"]').val(report.Complaint || '');
                $('input[name="date_repaired"]').val(formatDateForInput(report.Date_Repaired) || '');
                $('input[name="date_delivered"]').val(formatDateForInput(report.Date_Delivered) || '');

                $('#installation').prop('checked', report.installation || false);
                $('#repair').prop('checked', report.repair || false);
                $('#cleaning').prop('checked', report.cleaning || false);
                $('#field').prop('checked', report.Location === 'Field');
                $('#out_wty').prop('checked', report.out_wty || false);

                $('#parts-container').empty();
                if(report.parts_used?.length > 0) {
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

                $('#report_id').val(reportId);

                calculateTotals();
                $('#serviceReportListModal').modal('hide');
            } catch(error) {
                showAlert('danger', error.message);
            } finally {
                showLoading(false, '#serviceReportForm');
            }
        }


        function addPartRow(partData = {}) {
            const $template = $('.parts-row').first().clone(true, true);
            $template.find('select').val('');
            $template.find('input').val('');
            $template.find('.remove-part').show();

            const $partSelect = $template.find('.part-select');
            $partSelect.empty();
            $('.parts-row:first .part-select option').clone().appendTo($partSelect);

            if(partData.PartID) {
                $partSelect.val(partData.PartID);
                $template.find('.quantity-input').val(partData.Quantity);
                $template.find('.amount-input').val((partData.Price * partData.Quantity).toFixed(2));
            }

            $('#parts-container').append($template);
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


        function updatePartsDetails() {
            const row = $(this).closest('.parts-row');
            const selectedOption = row.find('.part-select option:selected');
            const price = parseFloat(selectedOption.data('price')) || 0;
            const quantity = parseFloat(row.find('.quantity-input').val()) || 0;
            const amount = price * quantity;

            const optionText = selectedOption.text();
            const stockMatch = optionText.match(/\((\d+) available\)/);
            const availableStock = stockMatch ? parseInt(stockMatch[1]) : 0;

            if(selectedOption.val() && quantity > 0) {
                if(quantity > availableStock) {
                    showAlert('warning',`Quantity exceeds available stock (${availableStock})`);
                    row.find('.quantity-input').val(availableStock);
                    return;
                }
            }

            row.find('.amount-input').val(amount.toFixed(2));
            calculateTotals();    
        }


        function calculateTotals() {
            let partsTotal = 0;
            let serviceCharge = 0;

            $('.parts-row').each(function() {
                const amount = parseFloat($(this).find('.amount-input').val()) || 0;
                partsTotal += amount;
            });

            if($('#installation').is(':checked')) serviceCharge += 1;
            if($('#repair').is(':checked')) serviceCharge += 1;
            if($('#cleaning').is(':checked')) serviceCharge += 1;
            if($('#checkup').is(':checked')) serviceCharge += 1;

            const deliveryCharge = parseFloat($('#pullout-delivery').val()) || 0;
            const grandTotal = partsTotal + serviceCharge + deliveryCharge;

            $('input[name="parts_charge"]').val(partsTotal.toFixed(2));
            $('input[name="labor"]').val(serviceCharge.toFixed(2));
            $('#total-amount, #total-amount-2').val(grandTotal.toFixed(2));
        }


        function formatDateForInput(dateString) {
            if(!dateString) return '';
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
            setTimeout(() => $('.alert-notification').alert('close'), 500);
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


        function initializeDateFields() {
            const today = new Date().toISOString().split('T')[0];
            $('#date-in').val(today);
        }

    </script>

</body>

</html>