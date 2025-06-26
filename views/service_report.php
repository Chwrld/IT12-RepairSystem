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
        .icon-btn:hover, .icon-btn:focus {
            background: #f8f9fa;
            border-color: #bdbdbd;
            box-shadow: 0 2px 8px rgba(53,59,72,0.10);
        }
        .blink-badge {
            animation: blink-badge 1.2s infinite alternate;
        }
        @keyframes blink-badge {
            0% { opacity: 1; }
            100% { opacity: 0.5; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="body-overlay"></div>

        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3><img src="../img/Repair.png" class="img-fluid"/><span>Repair Service</span></h3>
            </div>
            <ul class="list-unstyled components">
                <li><a href="home.php"><i class="material-icons">dashboard</i><span>Dashboard</span></a></li>
                <li><a href="customer_info.php"><i class="material-icons">people</i><span>Customer Info</span></a></li>
                <li class="active"><a href="service_report.php"><i class="material-icons">description</i><span>Service report</span></a></li>
                <li><a href="parts.php"><i class="material-icons">build</i><span>Parts</span></a></li>
                <li><a href="transactions.php"><i class="material-icons">payment</i><span>Transactions</span></a></li>
                <li><a href="staff.php"><i class="material-icons">engineering</i><span>Staff</span></a></li>
            </ul>
        </nav>

        <div id="content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <div class="xp-topbar">
                    <div class="row"> 
                        <div class="col-2 col-md-1 col-lg-1 order-2 order-md-1 align-self-center">
                            <div class="xp-menubar">
                                <span class="material-icons text-white">signal_cellular_alt</span>
                            </div>
                        </div>
                        <div class="col-md-5 col-lg-3 order-3 order-md-2">
                            <div class="xp-searchbar">
                                <form>
                                    <div class="input-group">
                                        <input type="search" class="form-control" placeholder="Search">
                                        <div class="input-group-append">
                                            <button class="btn" type="submit" id="button-addon2">GO</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="xp-breadcrumbbar text-center">
                    <h4 class="page-title">Service Report</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Service</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Service Report</li>
                    </ol>
                </div>
            </div>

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
                                                <input type="text" class="form-control" name="customer" placeholder="Enter Name">
                                            </div>
                                            <div class="col-md-3">
                                                <label>Appliance</label>
                                                <select class="form-control" name="appliance">
                                                    <option>Select Appliance</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Date In</label>
                                                <input type="date" class="form-control" name="date_in">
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
                                            <div class="col-md-3">
                                                <label>Service Type</label>
                                                <select class="form-control" name="service_type" required>
                                                    <option value="">Select Service Type</option>
                                                    <option value="Installation">Installation</option>
                                                    <option value="Repair">Repair</option>
                                                    <option value="Cleaning">Cleaning</option>
                                                    <option value="Check-Up">Check-Up</option>
                                                </select>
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
                                                    <input type="number" class="form-control quantity-input" name="quantity[]" placeholder="Quantity">
                                                </div>
                                                <div class="col-md-2 px-1">
                                                    <input type="number" class="form-control amount-input" name="amount[]" placeholder="Amount" disabled>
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
                                                <input type="text" class="form-control" name="labor" disabled>
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Pull-Out Delivery:</label>
                                                <input type="text" class="form-control" name="pullout_delivery" disabled>
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Total:</label>
                                                <input type="text" class="form-control" name="total" disabled>
                                            </div>
                                            <div class="col-md-3 ps-1 d-flex flex-column justify-content-end">
                                                <label class="mb-1">Parts Charge:</label>
                                                <input type="text" class="form-control" name="parts_charge" disabled>
                                            </div>
                                        </div>
                                        <div class="row mb-4"></div>
                                        <!-- Signature Fields Row -->
                                        <div class="row mb-2">
                                            <div class="col-md-3 pe-1 d-flex flex-column justify-content-end">
                                                <input type="text" class="form-control" name="receptionist" placeholder="Receptionist">
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <input type="text" class="form-control" name="supervisor" placeholder="Supervisor">
                                            </div>
                                            <div class="col-md-3 px-1 d-flex flex-column justify-content-end">
                                                <input type="text" class="form-control" name="technician" placeholder="Technician">
                                            </div>
                                            <div class="col-md-3 ps-1 d-flex flex-column justify-content-end">
                                                <input type="text" class="form-control" name="released_by" placeholder="Released By:">
                                            </div>
                                        </div>
                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4" style="gap: 1rem;">
                                            <button type="button" class="btn btn-secondary px-4">Cancel</button>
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
                                            <tr>
                                                <td>0001</td>
                                                <td>Chow Omega</td>
                                                <td>LG Split Type</td>
                                                <td>Repair</td>
                                                <td>06-16-25</td>
                                                <td>Pending</td>
                                                <td>$11,000</td>
                                                <td>
                                                    <a href="#" class="me-2"><i class="material-icons text-primary">edit</i></a>
                                                    <a href="#"><i class="material-icons text-danger">delete</i></a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>0002</td>
                                                <td>Jhoanna Robles</td>
                                                <td>Samsung Window Type</td>
                                                <td>Installation</td>
                                                <td>06-16-25</td>
                                                <td>Pending</td>
                                                <td>$20,000</td>
                                                <td>
                                                    <a href="#" class="me-2"><i class="material-icons text-primary">edit</i></a>
                                                    <a href="#"><i class="material-icons text-danger">delete</i></a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Service Report List Modal -->

                <!-- Footer -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="footer-in">
                            <p class="mb-0">2025 Repair Service - Ranes, Angelo C., Palen, Andrew E., Omega, Angel Andrea B.</p>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            // Toggle Sidebar
            $(".xp-menubar").on('click',function() {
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
                if($('.parts-row').length > 1) {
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
</body>
</html>