<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Reports</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
     <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/custom.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6c6e6cff;
            --secondary: #2d3748;
            --highlight: #e53e3e;
            --success: #28a745;
            --warning: #dd6b20;
            --info: #17a2b8;
            --light-bg: #f4f6f9;
            --card-bg: #ffffff;
            --text: #333;
            --text-light: #666;
            --border: #545455ff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: var(--light-bg);
            color: var(--text);
            line-height: 1.6;
            font-weight: 400;
        }
        
        .wrapper {
            display: flex;
        }

        /* Body Overlay */
        .body-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
            display: none;
        }

        .body-overlay.show-nav {
            display: block;
        }
        
        /* Main Content */
        #content {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        #content.active {
            width: 100%;
            margin-left: 0;
        }
        
        /* Header */
        .header {
            background: var(--primary);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        .header h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid white;
        }
        
        .content-area {
            padding: 20px;
            flex: 1;
            overflow-y: auto;
        }
        
        .page-title {
            margin-bottom: 20px;
            padding-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Card Styles */
        .card {
            background: var(--card-bg);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        /* Updated Search Box Styles */
        .search-box {
            position: relative;
            min-width: 250px;
        }
        
        .search-box .form-control {
            height: 38px;
            padding: 8px 12px 8px 35px;
            font-size: 14px;
            border: 1px solid var(--border);
            border-radius: 6px;
            transition: border-color 0.3s;
        }
        
        .search-box .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 18px;
            pointer-events: none;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text);
            margin: 0;
        }
        
        /* Button Styles */
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .btn:hover {
            color: white;
            background: green;
        }
        
        .btn-success {
            background: var(--success);
            color: white;
        }
        
        .btn-primary {
            background: #c9b508ff;
            color: white;
            border-radius: 5px !important;
        }
        
        .btn-info {
            background: var(--info);
            color: white;
        }
        
        .btn-warning {
            background: var(--warning);
            color: white;
        }
        
        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        
        .table th {
            background: #f8f9fa;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: var(--text);
            border-bottom: 2px solid #dee2e6;
        }
        
        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .table tr:hover {
            background-color: #f8f9fa;
        }
        
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0,0,0,.02);
        }
        
        /* Updated Badge Styles */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            background-color: transparent !important;
        }
        
        .bg-success {
            color: green;
           
        }
        
        .bg-warning {
            color: blue;
         
        }
        
        .bg-info {
            color: orange;
          
        }
        
        /* Updated Action Buttons */
        .btn-action {
            align-items: center;
            justify-content: center;
            gap: 3px;
            font-size: 1.0rem;
            transition: all 0.3s;
            margin-right: 8px;
            padding: 4px 6px;
            border-radius: 1px;
        }
        
        .btn-view {
            color: #6c757d;
        }
        
        .btn-edit { 
            color: #e5ff00ff;
        }
        .table td:last-child {
            white-space: nowrap;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
            align-items: center;
        }
        
        /* Modal Styles */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            display: none;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            border-radius: 14px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .modal-header {
            background: white !important;
            padding: 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
                
        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            color: black !important;
        }
        
        .close {
            background: none;
            font-size: 1.5rem;
            color: #ff0000ff;
            cursor: pointer;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text);
        }
        
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.2);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        
        /* Tabs */
        .tabs {
            display: flex;
            margin-bottom: 20px;
            
        }
        
        .tab {
            padding: 12px 20px;
            cursor: pointer;
            font-weight: 500;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .tab.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }
        
        /* Print Button Styles */
        .print-btn {
            color: #6c757d;
            border: none;
            border-radius: 3px;
            padding: 8px 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .print-btn:hover {
            color: #575d63ff;
        }
        
        .modal-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Report Details Styles */
        .info-label {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 5px;
        }
        
        .info-value {
            color: var(--text-light);
            padding: 8px 0;
        }
        
        /* Print Styles - FIXED */
        @media print {
            body * {
                visibility: hidden;
            }
            
            #reportDetailsModal,
            #reportDetailsModal * {
                visibility: visible;
            }
            
            #reportDetailsModal {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                height: auto !important;
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
                display: block !important;
                z-index: 9999 !important;
                overflow: visible !important;
            }
            
            .modal-content {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 20px !important;
                max-height: none !important;
                overflow: visible !important;
            }
            
            .modal-header, 
            .modal-footer, 
            .btn, 
            .close, 
            .modal-header-actions,
            .action-buttons {
                display: none !important;
            }
            
            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
                border-bottom: 2px solid #000;
                padding-bottom: 10px;
            }
            
            .print-header h2 {
                margin: 0;
                font-size: 24px;
                color: #000 !important;
            }
            
            .print-header p {
                margin: 5px 0 0 0;
                color: #000 !important;
            }
            
            .report-details {
                color: #000 !important;
            }
            
            .info-label {
                font-weight: bold;
                color: #000 !important;
            }
            
            .info-value {
                color: #000 !important;
                border-bottom: 1px solid #ddd;
                padding: 8px 0;
            }
            
            .badge {
                background-color: transparent !important;
                color: #000 !important;
                border: 1px solid #000 !important;
            }
            
            .form-row {
                display: block;
            }
            
            .form-group {
                margin-bottom: 15px;
                page-break-inside: avoid;
            }
        }
        
        .print-header {
            display: none;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #content {
                margin-left: 0;
                width: 100%;
            }

            /* Mobile responsive adjustments */
            #sidebar {
                margin-left: -250px;
                position: fixed;
                min-height: 100vh;
                z-index: 999;
            }
            
            #sidebar.active {
                margin-left: 0;
            }
            
            #sidebar.show-nav {
                margin-left: 0;
            }
            
            .body-overlay.show-nav {
                display: block;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .search-box {
                min-width: 200px;
                flex: 1;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .tabs {
                flex-direction: column;
            }
            
            .tab {
                border-bottom: 1px solid var(--border);
                border-left: 3px solid transparent;
            }
            
            .tab.active {
                border-left-color: var(--primary);
            }
        }
        
        @media (max-width: 576px) {
            .header-actions {
                flex-direction: column;
                gap: 10px;
                width: 100%;
            }
            
            .search-box {
                min-width: 100%;
            }
            
            .search-box .form-control {
                width: 100%;
            }
            
            .search-icon {
                left: 12px;
            }
            
            #createReportBtn {
                width: 100%;
                justify-content: center;
            }
        }

          /* navbar  */
        .navbar {
            background-color: #363a46ff;
            padding:  10px 40px 45px ;
            height: 50px;
            display: flex;
            align-items: center;
            margin-left: 20px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-brand h2 {
            color: #fff;
            font-weight: 600;
            font-size: 22px;
        }
        
        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
    </style>
</head>
<body>
    <div class="wrapper">
       

        <!-- Include Sidebar -->
        <?php include 'staff_sidebar.php'; ?>

        <div id="content">

             <!-- Navbar -->
             <?php
              $pageTitle = "Service Report";
              $pageCrumb = "Customer";
              include 'staffnavbar.php'; 
              ?>
       
            <div class="content-area">
                <!-- tabs -->
                <div class="tabs">
                    <div class="tab active" data-tab="reports"> Service Reports</div>
                    <div class="tab" data-tab="transactions">Service Transactions</div>
                </div>
                
                <!-- service Reports tabs -->
                <div class="tab-content active" id="reportsTab">
                    <div class="card">
                        <div class="card-header">
                           
                            <h5 class="card-title"></h5>
                            <div class="header-actions">
                                <div class="search-box">
                                    <span class="material-icons search-icon">search</span>
                                    <input type="text" id="searchReports" placeholder="Search reports..." class="form-control">
                                </div>
                                <button class="btn btn-success" id="createReportBtn">
                                    <span class="material-icons">add</span> Create Report
                                </button>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Report ID</th>
                                            <th>Customer</th>
                                            <th>Service Type</th>
                                            <th>Date Created</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="reportsTableBody">
                                        <!-- Reports data will be populated here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Transactions Tab -->
                <div class="tab-content" id="transactionsTab">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title"></h5>
                            <div class="filter-options">
                                <select id="statusFilter" class="form-control">
                                    <option value="all">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="completed">Completed</option>
                                    <option value="in-progress">In Progress</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Transaction ID</th>
                                            <th>Report ID</th>
                                            <th>Customer</th>
                                            <th>Service Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="transactionsTableBody">
                                        <!-- Transactions data here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Report Modal -->
    <div class="modal" id="createReportModal" >
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Create Service Report</h4>
                
                <div class="modal-header-actions">
                    <button type="button" class="close" id="closeCreateModal">&times;</button>
                </div>
            </div>
            <div class="modal-body">
                <div class="print-header">
                    <h2>Service Report</h2>
                </div>
                <form id="createReportForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Customer</label>
                            <select class="form-control" id="customerSelect" required>
                                <option value="">Select Customer</option>
                                <!-- Customers will be populated here -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Service Type</label>
                            <select class="form-control" id="serviceType" required>
                                <option value="">Select Service Type</option>
                                <option value="repair">Repair</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="installation">Installation</option>
                                <option value="inspection">Inspection</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Appliance/Equipment</label>
                            <input type="text" class="form-control" id="appliance" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Brand/Model</label>
                            <input type="text" class="form-control" id="brandModel">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Problem Description</label>
                        <textarea class="form-control" id="problemDescription" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Service Performed</label>
                        <textarea class="form-control" id="servicePerformed"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Parts Used</label>
                            <textarea class="form-control" id="partsUsed" placeholder="List parts used in the service"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Labor Hours</label>
                            <input type="number" class="form-control" id="laborHours" min="0" step="0.5">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Service Date</label>
                            <input type="date" class="form-control" id="serviceDate" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-control" id="reportStatus" required>
                                <option value="pending">Pending</option>
                                <option value="in-progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="closeCreateBtn">Cancel</button>
                <button type="button" class="btn btn-success" id="submitReportBtn">Create Report</button>
            </div>
        </div>
    </div>

    <!-- Report Details Modal -->
    <div class="modal" id="reportDetailsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Service Report Details</h4>
                <div class="modal-header-actions">
                    <button type="button" class="btn btn-primary" id="editReportBtn">
                        <span class="material-icons">edit</span> Edit Report
                    </button>
                    <button class="print-btn" id="printReportBtn">
                        <span class="material-icons">print</span> Print
                    </button>
                    <button type="button" class="close" id="closeDetailsModal">&times;</button>
                </div>
            </div>
            <div class="modal-body">
                <div class="print-header">
                    <h2>Service Report</h2>
                    <p>Generated on: <span id="printDate"></span></p>
                </div>
                <div class="report-details">
                    <div class="form-row">
                        <div class="form-group">
                            <div class="info-label">Report ID</div>
                            <div class="info-value" id="detailReportId"></div>
                        </div>
                        <div class="form-group">
                            <div class="info-label">Status</div>
                            <div class="info-value" id="detailReportStatus"></div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="info-label">Customer</div>
                            <div class="info-value" id="detailCustomer"></div>
                        </div>
                        <div class="form-group">
                            <div class="info-label">Service Type</div>
                            <div class="info-value" id="detailServiceType"></div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="info-label">Appliance/Equipment</div>
                            <div class="info-value" id="detailAppliance"></div>
                        </div>
                        <div class="form-group">
                            <div class="info-label">Brand/Model</div>
                            <div class="info-value" id="detailBrandModel"></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="info-label">Problem Description</div>
                        <div class="info-value" id="detailProblem"></div>
                    </div>
                    
                    <div class="form-group">
                        <div class="info-label">Service Performed</div>
                        <div class="info-value" id="detailServicePerformed"></div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="info-label">Parts Used</div>
                            <div class="info-value" id="detailPartsUsed"></div>
                        </div>
                        <div class="form-group">
                            <div class="info-label">Labor Hours</div>
                            <div class="info-value" id="detailLaborHours"></div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="info-label">Service Date</div>
                            <div class="info-value" id="detailServiceDate"></div>
                        </div>
                        <div class="form-group">
                            <div class="info-label">Created Date</div>
                            <div class="info-value" id="detailCreatedDate"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal footer removed as requested -->
        </div>
    </div>


    
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            // Sidebar Toggle - Same as your parts page
            $(".xp-menubar").on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });

            $(".xp-menubar,.body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });

            // Close sidebar when clicking on overlay
            $(".body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').removeClass('show-nav');
            });

            // Initialize the page
            initializeServiceReports();
        });

        // Sample data
        let customers = [
            { id: 1, name: "James Omosay", phone: "09072339518" },
            { id: 2, name: "Era Dumangcas", phone: "097565746" },
            { id: 3, name: "Ren Indino", phone: "09723264465" }
        ];

        let serviceReports = [
            {
                id: 1001,
                customerId: 1,
                customerName: "James Omosay",
                serviceType: "Repair",
                appliance: "Refrigerator",
                brandModel: "Samsung RT38",
                problemDescription: "Not cooling properly, temperature fluctuates",
                servicePerformed: "Cleaned condenser coils, replaced thermostat, recharged refrigerant",
                partsUsed: "Thermostat, refrigerant",
                laborHours: 2.5,
                serviceDate: "2025-10-05",
                createdDate: "2025-10-05",
                status: "completed"
            },
            {
                id: 1002,
                customerId: 2,
                customerName: "Era Dumangcas",
                serviceType: "Maintenance",
                appliance: "Air Conditioner",
                brandModel: "Carrier 2.5HP",
                problemDescription: "Regular maintenance service",
                servicePerformed: "Cleaned filters, checked refrigerant levels, inspected electrical connections",
                partsUsed: "None",
                laborHours: 1.5,
                serviceDate: "2025-10-06",
                createdDate: "2025-10-06",
                status: "in-progress"
            },
            {
                id: 1003,
                customerId: 3,
                customerName: "Ren Indino",
                serviceType: "Repair",
                appliance: "Washing Machine",
                brandModel: "LG Front Load",
                problemDescription: "Leaking water during wash cycle",
                servicePerformed: "",
                partsUsed: "",
                laborHours: 0,
                serviceDate: "2025-10-07",
                createdDate: "2025-10-07",
                status: "pending"
            }
        ];

        let transactions = [
            {
                id: 5001,
                reportId: 1001,
                customerName: "James Omosay",
                serviceDate: "2025-10-05",
                amount: 2500.00,
                status: "completed"
            },
            {
                id: 5002,
                reportId: 1002,
                customerName: "Era Dumangcas",
                serviceDate: "2025-10-06",
                amount: 1200.00,
                status: "pending"
            },
            {
                id: 5003,
                reportId: 1003,
                customerName: "Ren Indino",
                serviceDate: "2025-10-07",
                amount: 0.00,
                status: "pending"
            }
        ];

        // DOM Elements
        const createReportBtn = document.getElementById('createReportBtn');
        const createReportModal = document.getElementById('createReportModal');
        const closeCreateModal = document.getElementById('closeCreateModal');
        const closeCreateBtn = document.getElementById('closeCreateBtn');
        const submitReportBtn = document.getElementById('submitReportBtn');
        const reportDetailsModal = document.getElementById('reportDetailsModal');
        const closeDetailsModal = document.getElementById('closeDetailsModal');
        const customerSelect = document.getElementById('customerSelect');
        const reportsTableBody = document.getElementById('reportsTableBody');
        const transactionsTableBody = document.getElementById('transactionsTableBody');
        const tabs = document.querySelectorAll('.tab');
        const tabContents = document.querySelectorAll('.tab-content');
        const statusFilter = document.getElementById('statusFilter');
        const searchReports = document.getElementById('searchReports');
        const printReportBtn = document.getElementById('printReportBtn');
        const editReportBtn = document.getElementById('editReportBtn');

        // Initialize the page
        function initializeServiceReports() {
            // Populate customer dropdown
            populateCustomerSelect();
            
            // Render tables
            renderReportsTable();
            renderTransactionsTable();
            
            // Event listeners
            setupEventListeners();
            
            // Set current date for service date field
            document.getElementById('serviceDate').valueAsDate = new Date();
        }

        // Populate customer dropdown
        function populateCustomerSelect() {
            customerSelect.innerHTML = '<option value="">Select Customer</option>';
            customers.forEach(customer => {
                const option = document.createElement('option');
                option.value = customer.id;
                option.textContent = `${customer.name} (${customer.phone})`;
                customerSelect.appendChild(option);
            });
        }

        // Setup event listeners
        function setupEventListeners() {
            // Create report modal
            createReportBtn.addEventListener('click', () => showModal(createReportModal));
            closeCreateModal.addEventListener('click', () => hideModal(createReportModal));
            closeCreateBtn.addEventListener('click', () => hideModal(createReportModal));
            
            // Report details modal
            closeDetailsModal.addEventListener('click', () => hideModal(reportDetailsModal));
            
            // Submit report form
            submitReportBtn.addEventListener('click', createNewReport);
            
            // Tab switching
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    switchTab(tabId);
                });
            });
            
            // Filter transactions by status
            statusFilter.addEventListener('change', renderTransactionsTable);
            
            // Search reports
            searchReports.addEventListener('input', filterReports);
            
            // Print buttons
            printReportBtn.addEventListener('click', printReportDetails);
            
            // Edit report button
            editReportBtn.addEventListener('click', editCurrentReport);
        }

        // Switch between tabs
        function switchTab(tabId) {
            // Update active tab
            tabs.forEach(tab => {
                if (tab.getAttribute('data-tab') === tabId) {
                    tab.classList.add('active');
                } else {
                    tab.classList.remove('active');
                }
            });
            
            // Update active tab content
            tabContents.forEach(content => {
                if (content.id === `${tabId}Tab`) {
                    content.classList.add('active');
                } else {
                    content.classList.remove('active');
                }
            });
        }

        // Render reports table
        function renderReportsTable() {
            reportsTableBody.innerHTML = '';
            
            if (serviceReports.length === 0) {
                reportsTableBody.innerHTML = `
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px;">
                            No service reports found.
                        </td>
                    </tr>
                `;
                return;
            }
            
            serviceReports.forEach(report => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>#${report.id}</td>
                    <td>${report.customerName}</td>
                    <td>${report.serviceType}</td>
                    <td>${formatDate(report.createdDate)}</td>
                    <td><span class="badge ${getStatusBadgeClass(report.status)}">${getStatusText(report.status)}</span></td>
                    <td>
                        <div class="action-buttons">
                            <a href="#" class="btn-action btn-view" onclick="viewReportDetails(${report.id})">
                                <i class="material-icons" style="font-size: 1.2em;">visibility</i>
                            </a>
                            <a href="#" class="btn-action btn-edit" onclick="editReport(${report.id})">
                                <i class="material-icons" style="font-size: 1.2em;">edit</i>
                            </a>
                          
                        </div>
                    </td>
                `;
                reportsTableBody.appendChild(row);
            });
        }

        // Render transactions table
        function renderTransactionsTable() {
            transactionsTableBody.innerHTML = '';
            
            const statusFilterValue = statusFilter.value;
            let filteredTransactions = transactions;
            
            if (statusFilterValue !== 'all') {
                filteredTransactions = transactions.filter(transaction => 
                    transaction.status === statusFilterValue
                );
            }
            
            if (filteredTransactions.length === 0) {
                transactionsTableBody.innerHTML = `
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px;">
                            No transactions found.
                        </td>
                    </tr>
                `;
                return;
            }
            
            filteredTransactions.forEach(transaction => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>#${transaction.id}</td>
                    <td>#${transaction.reportId}</td>
                    <td>${transaction.customerName}</td>
                    <td>${formatDate(transaction.serviceDate)}</td>
                    <td>₱${transaction.amount.toFixed(2)}</td>
                    <td><span class="badge ${getStatusBadgeClass(transaction.status)}">${getStatusText(transaction.status)}</span></td>
                    <td>
                    </td>
                `;
                transactionsTableBody.appendChild(row);
            });
        }

        // Filter reports based on search input
        function filterReports() {
            const searchTerm = searchReports.value.toLowerCase();
            const filteredReports = serviceReports.filter(report => {
                const customerName = report.customerName.toLowerCase();
                const serviceType = report.serviceType.toLowerCase();
                const appliance = report.appliance.toLowerCase();
                
                return customerName.includes(searchTerm) || 
                       serviceType.includes(searchTerm) || 
                       appliance.includes(searchTerm);
            });
            
            renderFilteredReports(filteredReports);
        }

        // Render filtered reports
        function renderFilteredReports(filteredReports) {
            reportsTableBody.innerHTML = '';
            
            if (filteredReports.length === 0) {
                reportsTableBody.innerHTML = `
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px;">
                            No reports match your search.
                        </td>
                    </tr>
                `;
                return;
            }
            
            filteredReports.forEach(report => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>#${report.id}</td>
                    <td>${report.customerName}</td>
                    <td>${report.serviceType}</td>
                    <td>${formatDate(report.createdDate)}</td>
                    <td><span class="badge ${getStatusBadgeClass(report.status)}">${getStatusText(report.status)}</span></td>
                    <td>
                        <div class="action-buttons">
                            <a href="#" class="btn-action btn-view" onclick="viewReportDetails(${report.id})">
                                <i class="material-icons" style="font-size: 1.2em;">visibility</i>
                            </a>
                            <a href="#" class="btn-action btn-edit" onclick="editReport(${report.id})">
                                <i class="material-icons" style="font-size: 1.2em;">edit</i>
                            </a>
                            ${report.status !== 'completed' ? `
                            <a href="#" class="btn-action btn-complete" onclick="completeReport(${report.id})">
                                <i class="material-icons" style="font-size: 1.2em;">check</i>
                            </a>
                            ` : ''}
                        </div>
                    </td>
                `;
                reportsTableBody.appendChild(row);
            });
        }

        // Create new service report
        function createNewReport() {
            const customerId = parseInt(customerSelect.value);
            const customer = customers.find(c => c.id === customerId);
            
            if (!customer) {
                alert('Please select a customer');
                return;
            }
            
            const newReport = {
                id: generateReportId(),
                customerId: customerId,
                customerName: customer.name,
                serviceType: document.getElementById('serviceType').value,
                appliance: document.getElementById('appliance').value,
                brandModel: document.getElementById('brandModel').value,
                problemDescription: document.getElementById('problemDescription').value,
                servicePerformed: document.getElementById('servicePerformed').value,
                partsUsed: document.getElementById('partsUsed').value,
                laborHours: parseFloat(document.getElementById('laborHours').value) || 0,
                serviceDate: document.getElementById('serviceDate').value,
                createdDate: new Date().toISOString().split('T')[0],
                status: document.getElementById('reportStatus').value
            };
            
            // Add to reports array
            serviceReports.push(newReport);
            
            // Create corresponding transaction
            const newTransaction = {
                id: generateTransactionId(),
                reportId: newReport.id,
                customerName: customer.name,
                serviceDate: newReport.serviceDate,
                amount: calculateAmount(newReport.laborHours),
                status: newReport.status === 'completed' ? 'completed' : 'pending'
            };
            
            transactions.push(newTransaction);
            
            // Update UI
            renderReportsTable();
            renderTransactionsTable();
            
            // Close modal and reset form
            hideModal(createReportModal);
            document.getElementById('createReportForm').reset();
            document.getElementById('serviceDate').valueAsDate = new Date();
            
            alert('Service report created successfully!');
        }

        // View report details
        function viewReportDetails(id) {
            const report = serviceReports.find(r => r.id === id);
            if (!report) return;
            
            // Populate modal with report details
            document.getElementById('detailReportId').textContent = `#${report.id}`;
            document.getElementById('detailReportStatus').innerHTML = `<span class="badge ${getStatusBadgeClass(report.status)}">${getStatusText(report.status)}</span>`;
            document.getElementById('detailCustomer').textContent = report.customerName;
            document.getElementById('detailServiceType').textContent = report.serviceType;
            document.getElementById('detailAppliance').textContent = report.appliance;
            document.getElementById('detailBrandModel').textContent = report.brandModel || 'N/A';
            document.getElementById('detailProblem').textContent = report.problemDescription;
            document.getElementById('detailServicePerformed').textContent = report.servicePerformed || 'N/A';
            document.getElementById('detailPartsUsed').textContent = report.partsUsed || 'None';
            document.getElementById('detailLaborHours').textContent = report.laborHours || '0';
            document.getElementById('detailServiceDate').textContent = formatDate(report.serviceDate);
            document.getElementById('detailCreatedDate').textContent = formatDate(report.createdDate);
            
            // Set print date
            document.getElementById('printDate').textContent = new Date().toLocaleDateString();
            
            // Store the current report ID for editing
            editReportBtn.setAttribute('data-report-id', id);
            
            showModal(reportDetailsModal);
        }

        // Edit report from table
        function editReport(id) {
            // In a real application, this would open an edit form
            alert(`Edit functionality for report #${id} would open here`);
        }

        // Edit current report from details modal
        function editCurrentReport() {
            const reportId = editReportBtn.getAttribute('data-report-id');
            if (reportId) {
                // In a real application, this would open an edit form
                alert(`Edit functionality for report #${reportId} would open here`);
            }
        }

        // Complete report
        function completeReport(id) {
            const report = serviceReports.find(r => r.id === id);
            if (!report) return;
            
            if (confirm(`Mark report #${id} as completed?`)) {
                // Update report status
                report.status = 'completed';
                
                // Update corresponding transaction
                const transaction = transactions.find(t => t.reportId === id);
                if (transaction) {
                    transaction.status = 'completed';
                }
                
                // update UI
                renderReportsTable();
                renderTransactionsTable();
                
                alert('Report marked as completed!');
            }
        }

        // view transaction details
        function viewTransactionDetails(id) {
            const transaction = transactions.find(t => t.id === id);
            if (!transaction) return;
            
            const report = serviceReports.find(r => r.id === transaction.reportId);
            
            let details = `Transaction #${transaction.id}\n`;
            details += `Report: #${transaction.reportId}\n`;
            details += `Customer: ${transaction.customerName}\n`;
            details += `Service Date: ${formatDate(transaction.serviceDate)}\n`;
            details += `Amount: ₱${transaction.amount.toFixed(2)}\n`;
            details += `Status: ${getStatusText(transaction.status)}\n`;
            
            if (report) {
                details += `\nService Details:\n`;
                details += `Service Type: ${report.serviceType}\n`;
                details += `Appliance: ${report.appliance}\n`;
                details += `Problem: ${report.problemDescription}\n`;
            }
            
            alert(details);
        }

        // Print report details - FIXED FUNCTION
        function printReportDetails() {
            // Show print header
            const printHeader = document.querySelector('.print-header');
            if (printHeader) {
                printHeader.style.display = 'block';
            }
            
            // Trigger print
            window.print();
            
            // Hide print header after printing
            setTimeout(() => {
                if (printHeader) {
                    printHeader.style.display = 'none';
                }
            }, 500);
        }

        // Helper functions
        function showModal(modal) {
            modal.classList.add('active');
        }

        function hideModal(modal) {
            modal.classList.remove('active');
        }

        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString(undefined, options);
        }

        function getStatusBadgeClass(status) {
            switch(status) {
                case 'completed': return 'bg-success';
                case 'in-progress': return 'bg-info';
                case 'pending': return 'bg-warning';
                default: return 'bg-secondary';
            }
        }

        function getStatusText(status) {
            switch(status) {
                case 'completed': return 'Completed';
                case 'in-progress': return 'In Progress';
                case 'pending': return 'Pending';
                default: return status;
            }
        }

        function generateReportId() {
            return Math.max(...serviceReports.map(r => r.id), 1000) + 1;
        }

        function generateTransactionId() {
            return Math.max(...transactions.map(t => t.id), 5000) + 1;
        }

        function calculateAmount(laborHours) {
            const hourlyRate = 500;
            return laborHours * hourlyRate;
        }
    </script>
</body>
</html>