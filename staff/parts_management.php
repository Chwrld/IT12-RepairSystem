<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parts Management</title>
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
            --border: #e2e8f0;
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

       
        
        /* Main Content */
        #content {
            width: calc(100% - 250px);
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        #content.active {
            width: 100%;
            margin-left: 0;
        }
        
        .container {
            max-width: 100%; /* Changed to full width */
            margin: 0 auto;
            padding: 20px;
            flex: 1;
            width: 100%;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .header h1 {
            color: var(--primary);
            font-weight: 600;
        }
        
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }
        
        .tab {
            padding: 12px 24px;
            cursor: pointer;
            font-weight: 500;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .tab.active {
            color: var(--primary);
            border-bottom: 3px solid var(--primary);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .main-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            min-height: 600px;
            display: flex;
            flex-direction: column;
            width: 100%; /* Added full width */
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .card-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--text);
        }
        
        .card-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        /* Updated Search and Filters Layout */
        .search-filters-container {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            align-items: flex-end;
        }
        
        .search-box {
            display: flex;
            flex: 1;
            max-width: 400px;
        }
        
        .search-input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 6px 0 0 6px;
            outline: none;
            font-size: 14px;
        }
        
        .search-btn {
            background: white;
            color: black;
            border: 1px solid var(--border);
            padding: 12px 20px;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .filters {
            display: flex;
            gap: 15px;
            flex: 2;
            justify-content: flex-end;
        }
        
        .filter-select {
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: white;
            outline: none;
            font-size: 14px;
            min-width: 150px;
            flex: 1;
            max-width: 200px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            flex: 1;
        }
        
        .table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid var(--border);
            color: var(--text);
        }
        
        .table td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        
        .table tr:hover {
            background-color: rgba(0,0,0,0.02);
        }
        
        /*  Badge */
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            background: transparent !important;
        }
        
        .bg-success {
            color: #28a745;
           
        }
        
        .bg-warning {
            color: #ffc107;
           
        }
        
        .bg-danger {
            color: #dc3545;
           
        }
        
        .bg-info {
            color: #17a2b8;
        }
        
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-success {
            background: var(--success);
            color: white;
        }
        
        .btn-danger {
            background: var(--highlight);
            color: white;
        }
        
        .btn:hover {
            background: var(--secondary);
            color: white;
        }
        
        .btn-sm {
            padding: 10px;
            font-size: 13px;
        }
        
        .modal {
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 700px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-title {
            font-size: 18px;
            font-weight: 600;
        }
        
        .close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--text-light);
        }
        
        .modal-body {
            padding: 20px;
        }
        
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
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 6px;
            outline: none;
            font-size: 14px;
        }
        
        .form-control:focus {
            border-color: var(--primary);
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-col {
            flex: 1;
        }
        
        .modal-footer {
            padding: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success);
            border: 1px solid rgba(40, 167, 69, 0.2);
        }
        
        .alert-danger {
            background: rgba(229, 62, 62, 0.1);
            color: var(--highlight);
            border: 1px solid rgba(229, 62, 62, 0.2);
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quantity-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .quantity-btn:hover {
            background: var(--light-bg);
        }
        
        .quantity-input {
            width: 60px;
            text-align: center;
            padding: 6px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-size: 14px;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--border);
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item-info {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: 500;
            margin-bottom: 4px;
        }
        
        .cart-item-sku {
            font-size: 12px;
            color: var(--text-light);
        }
        
        .cart-item-price {
            font-weight: 500;
            font-size: 16px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .empty-state .material-icons {
            font-size: 80px;
            margin-bottom: 20px;
            color: var(--border);
        }
        
        .empty-state div {
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 500;
        }
        
        .empty-state p {
            font-size: 14px;
            max-width: 300px;
            line-height: 1.5;
        }

        .requests-container {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .request-card {
            background: var(--card-bg);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid var(--border);
        }

        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .request-info h4 {
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--text);
            font-size: 16px;
        }

        .request-date {
            font-size: 13px;
            color: var(--text-light);
        }

        .request-status {
            text-align: right;
        }

        .request-total {
            font-weight: 600;
            font-size: 16px;
            margin-top: 5px;
        }

        .request-parts {
            border-top: 1px solid var(--border);
            padding-top: 15px;
        }

        .part-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .part-item:last-child {
            border-bottom: none;
        }

        .cart-container {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .cart-total {
            margin-top: auto;
            padding-top: 20px;
            border-top: 2px solid var(--border);
            text-align: right;
        }

        .total-amount {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }
        
        @media (max-width: 768px) {
            .search-filters-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .search-box {
                max-width: 100%;
            }
            
            .filters {
                flex-direction: column;
                width: 100%;
            }
            
            .filter-select {
                max-width: 100%;
            }
            
            .form-row {
                flex-direction: column;
            }
            
            .table {
                display: block;
                overflow-x: auto;
            }

            #content {
                width: 100%;
                margin-left: 0;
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
            
            

            .card-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .main-card {
                padding: 20px;
                min-height: 500px;
            }

            .request-header {
                flex-direction: column;
                gap: 10px;
            }

            .request-status {
                text-align: left;
            }
            
            
            .user-info {
                display: none;
            }
            
        }


        /* Core css in all pages */
         .actions-col {
            min-width: 180px;
            /* Adjust as needed */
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
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Pagination footer styling copied from archive_history.php  */
         .pagination .page-link {
            color: #242424ff;
            border-color: #dee2e6;
        }
        .pagination .page-item.active .page-link {
            background-color: #242424ff;
            border-color: #242424ff;
            color: #fff;
        }
        .pagination .page-item.disabled .page-link {
            color: #6c757d;
        }  
    </style>
</head>
<body>
    <div class="wrapper">

        <!-- include Sidebar -->
        <?php include 'staff_sidebar.php'; ?>

        <div id="content">
            <!-- staffnavbar -->
              <?php
              $pageTitle = "Parts Management";
              include 'staffnavbar.php'; 
              ?>

            <!-- Main Content -->
            <div class="container">
                <div class="tabs">
                    <div class="tab active" data-tab="inventory">Parts Inventory</div>
                    <div class="tab" data-tab="requests">Parts Requests</div>
                    <div class="tab" data-tab="cart">Request Cart</div>
                </div>
                
                <!-- inventory Tab -->
                <div class="tab-content active" id="inventory">
                    <div class="main-card">
                       
                        <div class="card-content">
                            <!-- Updated Search and Filters Layout -->
                            <div class="search-filters-container">
                                <div class="search-box">
                                    <input type="text" class="search-input" placeholder="Search parts">
                                    <button class="search-btn">
                                        <span class="material-icons">search</span>
                                    </button>
                                </div>
                                
                                <!-- <div class="filters">
                                    <select class="filter-select" id="categoryFilter">
                                        <option value="">All Categories</option>
                                        <option value="electronics">Electronics</option>
                                        <option value="mechanical">Mechanical</option>
                                        <option value="electrical">Electrical</option>
                                        <option value="plumbing">Plumbing</option>
                                    </select>
                                    
                                    <select class="filter-select" id="statusFilter">
                                        <option value="">All Status</option>
                                        <option value="in-stock">In Stock</option>
                                        <option value="low-stock">Low Stock</option>
                                        <option value="out-of-stock">Out of Stock</option>
                                    </select>
                                </div> -->

                            </div>
                            
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th style="width: 25%">Part Name</th>
                                        <th style="width: 15%">SKU</th>
                                        <th style="width: 25%">Category</th>
                                        <th style="width: 15%">Price</th>
                                        <th style="width: 10%">Stock</th>
                                        <th style="width: 10%">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="partsTableBody">
                                    <!-- parts will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-3 border-top">
                            <div class="text-muted">
                                <span id="partsPaginationInfo">Showing 0 to 0 of 0 entries</span>
                            </div>
                            <nav aria-label="Parts navigation">
                                <ul class="pagination pagination-sm mb-0" id="partsPagination"></ul>
                            </nav>
                        </div>
                    </div>
                </div>
                
                <!-- requests Tab -->
                <div class="tab-content" id="requests">
                    <div class="main-card">
                        <div class="card-header">
                            <div class="card-title">My Parts Requests</div>
                            <button class="btn btn-primary" id="newRequestBtn">
                                <span class="material-icons">add</span>
                                New Request
                            </button>
                        </div>
                        <div class="card-content">
                            <div id="requestsList">
                                <!-- requests will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- cart Tab -->
                <div class="tab-content" id="cart">
                    <div class="main-card">
                        <div class="card-header">
                            <div class="card-title">Parts Request Cart</div>
                            <button class="btn btn-success" id="submitRequestBtn">
                                <span class="material-icons">send</span>
                                Submit Request
                            </button>
                        </div>
                        <div class="card-content">
                            <div id="cartItems">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- request Parts Modal -->
    <div class="modal" id="requestPartsModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Request Parts for Service Job</div>
                <button class="close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Service Job ID</label>
                    <input type="text" class="form-control" id="jobId" placeholder="Enter service job ID">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Select Parts</label>
                    <div id="partsSelection">
                        <!-- parts selection will be populated by JavaScript -->
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Notes (Optional)</label>
                    <textarea class="form-control" id="requestNotes" rows="3" placeholder="Add any notes about this request..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn" id="cancelRequestBtn">Cancel</button>
                <button class="btn btn-primary" id="addToCartBtn">Add to Cart</button>
            </div>
        </div>
    </div>
    
    <!-- submit Request Modal -->
    <div class="modal" id="submitRequestModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Submit Parts Request</div>
                <button class="close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="alert alert-success" id="successAlert" style="display: none;">
                    Parts request submitted successfully!
                </div>
                
                <div class="form-group">
                    <label class="form-label">Priority</label>
                    <select class="form-control" id="requestPriority">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Required By Date</label>
                    <input type="date" class="form-control" id="requiredByDate">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Additional Notes</label>
                    <textarea class="form-control" id="submitNotes" rows="3" placeholder="Add any additional notes..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn" id="cancelSubmitBtn">Cancel</button>
                <button class="btn btn-success" id="confirmSubmitBtn">Submit Request</button>
            </div>
        </div>
    </div>
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <!-- <script>
        $(document).ready(function() {
            // Sidebar Toggle - Same as your parts page
            $(".xp-menubar").on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });

            $(".xp-menubar,.body-overlay").on('click', function() {
                $('#sidebar').toggleClass('show-nav');
            });

            // Close sidebar when clicking on overlay
            $(".body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').removeClass('show-nav');
            });

            // Initialize the application
            init();
        });

        // sample data for parts inventory
        const partsData = [
            { id: 1, name: "LCD Screen 15.6\"", sku: "LCD-156-001", category: "electronics", price: 89.99, stock: 15, minStock: 5 },
            { id: 2, name: "Laptop Battery 60Wh", sku: "BAT-60W-002", category: "electronics", price: 49.99, stock: 8, minStock: 5 },
            { id: 3, name: "Keyboard Assembly", sku: "KB-ASM-003", category: "electronics", price: 34.99, stock: 12, minStock: 5 },
            { id: 4, name: "Power Adapter 65W", sku: "PWR-65W-004", category: "electronics", price: 29.99, stock: 20, minStock: 5 },
            { id: 5, name: "Water Pump 1/2 HP", sku: "WP-05HP-005", category: "plumbing", price: 129.99, stock: 4, minStock: 3 },
            { id: 6, name: "Pressure Switch", sku: "PS-30PSI-006", category: "plumbing", price: 24.99, stock: 10, minStock: 5 },
            { id: 7, name: "Circuit Breaker 20A", sku: "CB-20A-007", category: "electrical", price: 12.99, stock: 25, minStock: 10 },
            { id: 8, name: "Wiring Harness", sku: "WH-10FT-008", category: "electrical", price: 18.99, stock: 7, minStock: 5 },
            { id: 9, name: "Motor Bearing", sku: "MB-6203-009", category: "mechanical", price: 8.99, stock: 30, minStock: 15 },
            { id: 10, name: "Drive Belt", sku: "DB-5L-010", category: "mechanical", price: 14.99, stock: 6, minStock: 5 }
        ];

        // sample data for parts requests
        let partsRequests = [
            { id: 1001, jobId: "SJ-2023-0456", date: "2023-10-15", status: "approved", parts: [
                { partId: 1, name: "LCD Screen 15.6\"", sku: "LCD-156-001", quantity: 2, price: 89.99 }
            ], total: 179.98 },
            { id: 1002, jobId: "SJ-2023-0489", date: "2023-10-18", status: "pending", parts: [
                { partId: 5, name: "Water Pump 1/2 HP", sku: "WP-05HP-005", quantity: 1, price: 129.99 },
                { partId: 6, name: "Pressure Switch", sku: "PS-30PSI-006", quantity: 1, price: 24.99 }
            ], total: 154.98 }
        ];

        // cart for current request
        let currentCart = {
            jobId: "",
            parts: [],
            notes: ""
        };

        // DOM elements
        const tabs = document.querySelectorAll('.tab');
        const tabContents = document.querySelectorAll('.tab-content');
        const partsTableBody = document.getElementById('partsTableBody');
        const requestsList = document.getElementById('requestsList');
        const cartItems = document.getElementById('cartItems');
        const cartTab = document.querySelector('.tab[data-tab="cart"]');
        
        // modal elements
        const requestPartsModal = document.getElementById('requestPartsModal');
        const submitRequestModal = document.getElementById('submitRequestModal');
        const newRequestBtn = document.getElementById('newRequestBtn');
        const submitRequestBtn = document.getElementById('submitRequestBtn');
        const closeButtons = document.querySelectorAll('.close');
        const cancelRequestBtn = document.getElementById('cancelRequestBtn');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const cancelSubmitBtn = document.getElementById('cancelSubmitBtn');
        const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');

        // initialize the application
        function init() {
            renderPartsTable();
            renderRequestsList();
            updateCartTab();
            setupEventListeners();
        }

        // set up event listeners
        function setupEventListeners() {

            // tab switching
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const tabId = tab.getAttribute('data-tab');
                    switchTab(tabId);
                });
            });

            // modal controls
            newRequestBtn.addEventListener('click', () => openRequestPartsModal());
            submitRequestBtn.addEventListener('click', () => openSubmitRequestModal());
            
            closeButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    requestPartsModal.style.display = 'none';
                    submitRequestModal.style.display = 'none';
                });
            });
            
            cancelRequestBtn.addEventListener('click', () => {
                requestPartsModal.style.display = 'none';
            });
            
            addToCartBtn.addEventListener('click', () => {
                addToCart();
                requestPartsModal.style.display = 'none';
                switchTab('cart');
            });
            
            cancelSubmitBtn.addEventListener('click', () => {
                submitRequestModal.style.display = 'none';
            });
            
            confirmSubmitBtn.addEventListener('click', () => {
                submitRequest();
            });

            // search and filter functionality
            document.querySelector('.search-btn').addEventListener('click', filterParts);
            document.querySelector('.search-input').addEventListener('keyup', filterParts);
            document.getElementById('categoryFilter').addEventListener('change', filterParts);
            document.getElementById('statusFilter').addEventListener('change', filterParts);
        }

        // switch between tabs
        function switchTab(tabId) {
            tabs.forEach(tab => {
                if (tab.getAttribute('data-tab') === tabId) {
                    tab.classList.add('active');
                } else {
                    tab.classList.remove('active');
                }
            });
            
            tabContents.forEach(content => {
                if (content.id === tabId) {
                    content.classList.add('active');
                } else {
                    content.classList.remove('active');
                }
            });
        }

        // render parts table
        function renderPartsTable(filteredParts = partsData) {
            partsTableBody.innerHTML = '';
            
            if (filteredParts.length === 0) {
                partsTableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="empty-state">
                            <span class="material-icons">inventory_2</span>
                            <div>No parts found matching your criteria</div>
                            <p>Try adjusting your search or filters</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            filteredParts.forEach(part => {
                const status = getStockStatus(part.stock, part.minStock);
                const statusClass = getStatusClass(status);
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td style="width: 25%">${part.name}</td>
                    <td style="width: 15%">${part.sku}</td>
                    <td style="width: 25%">${formatCategory(part.category)}</td>
                    <td style="width: 15%">₱${part.price.toFixed(2)}</td>
                    <td style="width: 10%">${part.stock}</td>
                    <td style="width: 10%"><span class="badge ${statusClass}">${status}</span></td>
                    <td>${part.stock}</td>
                    <td><span class="badge ${statusClass}">${status}</span></td>
                    <td>
                        <button class="btn btn-primary btn-sm request-part-btn" data-part-id="${part.id}">
                            <span class="material-icons" style="font-size: 16px;">add_shopping_cart</span>
                            Request
                        </button>
                    </td>
                `;
                partsTableBody.appendChild(row);
            });
            
            // add event listeners 
            document.querySelectorAll('.request-part-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const partId = parseInt(e.currentTarget.getAttribute('data-part-id'));
                    openRequestPartsModal(partId);
                });
            });
        }

        // render requests list
        function renderRequestsList() {
            requestsList.innerHTML = '';
            
            if (partsRequests.length === 0) {
                requestsList.innerHTML = `
                    <div class="empty-state">
                        <span class="material-icons">assignment</span>
                        <div>No parts requests yet</div>
                        <p>Create your first parts request to get started</p>
                    </div>
                `;
                return;
            }
            
            partsRequests.forEach(request => {
                const statusClass = getRequestStatusClass(request.status);
                const requestCard = document.createElement('div');
                requestCard.className = 'request-card';
                requestCard.innerHTML = `
                    <div class="request-header">
                        <div class="request-info">
                            <h4>Request #${request.id} - Job ${request.jobId}</h4>
                            <div class="request-date">Submitted on ${formatDate(request.date)}</div>
                        </div>
                        <div class="request-status">
                            <span class="badge ${statusClass}">${request.status}</span>
                            <div class="request-total">₱${request.total.toFixed(2)}</div>
                        </div>
                    </div>
                    <div class="request-parts">
                        ${request.parts.map(part => `
                            <div class="part-item">
                                <div>
                                    <div style="font-weight: 500;">${part.name}</div>
                                    <div style="font-size: 12px; color: var(--text-light);">${part.sku}</div>
                                </div>
                                <div style="text-align: right;">
                                    <div>${part.quantity} x ₱${part.price.toFixed(2)}</div>
                                    <div style="font-weight: 500;">₱${(part.quantity * part.price).toFixed(2)}</div>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                `;
                requestsList.appendChild(requestCard);
            });
        }

        // update cart tab
        function updateCartTab() {
            const itemCount = currentCart.parts.reduce((total, item) => total + item.quantity, 0);
            cartTab.textContent = `Request Cart (${itemCount})`;
            
            cartItems.innerHTML = '';
            
            if (currentCart.parts.length === 0) {
                cartItems.innerHTML = `
                    <div class="empty-state">
                        <span class="material-icons">shopping_cart</span>
                        <div>Your cart is empty</div>
                        <p>Add parts to your request to get started</p>
                    </div>
                `;
                return;
            }
            
            let totalAmount = 0;
            
            currentCart.parts.forEach(item => {
                const itemTotal = item.quantity * item.price;
                totalAmount += itemTotal;
                
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-sku">${item.sku}</div>
                    </div>
                    <div class="quantity-control">
                        <button class="quantity-btn decrease-btn" data-part-id="${item.partId}">-</button>
                        <input type="number" class="quantity-input" value="${item.quantity}" min="1" data-part-id="${item.partId}">
                        <button class="quantity-btn increase-btn" data-part-id="${item.partId}">+</button>
                    </div>
                    <div class="cart-item-price">₱${itemTotal.toFixed(2)}</div>
                    <button class="btn btn-danger btn-sm remove-btn" data-part-id="${item.partId}">
                        <span class="material-icons" style="font-size: 16px;">delete</span>
                    </button>
                `;
                cartItems.appendChild(cartItem);
            });
            
            // add total row
            const totalRow = document.createElement('div');
            totalRow.className = 'cart-total';
            totalRow.innerHTML = `
                <div style="font-size: 18px; margin-bottom: 10px;">Total Amount:</div>
                <div class="total-amount">₱${totalAmount.toFixed(2)}</div>
            `;
            cartItems.appendChild(totalRow);
            
            // add event listeners to cart controls
            document.querySelectorAll('.decrease-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const partId = parseInt(e.currentTarget.getAttribute('data-part-id'));
                    updateCartQuantity(partId, -1);
                });
            });
            
            document.querySelectorAll('.increase-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const partId = parseInt(e.currentTarget.getAttribute('data-part-id'));
                    updateCartQuantity(partId, 1);
                });
            });
            
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', (e) => {
                    const partId = parseInt(e.currentTarget.getAttribute('data-part-id'));
                    const quantity = parseInt(e.currentTarget.value) || 1;
                    setCartQuantity(partId, quantity);
                });
            });
            
            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const partId = parseInt(e.currentTarget.getAttribute('data-part-id'));
                    removeFromCart(partId);
                });
            });
        }

        // open request parts modal
        function openRequestPartsModal(preSelectPartId = null) {
            const partsSelection = document.getElementById('partsSelection');
            partsSelection.innerHTML = '';
            
            partsData.forEach(part => {
                const status = getStockStatus(part.stock, part.minStock);
                const statusClass = getStatusClass(status);
                
                const partItem = document.createElement('div');
                partItem.className = 'cart-item';
                partItem.innerHTML = `
                    <div class="cart-item-info">
                        <div class="cart-item-name">${part.name}</div>
                        <div class="cart-item-sku">${part.sku} - <span class="badge ${statusClass}">${status}</span></div>
                    </div>
                    <div class="quantity-control">
                        <button class="quantity-btn decrease-select-btn" data-part-id="${part.id}">-</button>
                        <input type="number" class="quantity-input select-quantity" value="${preSelectPartId === part.id ? 1 : 0}" min="0" max="${part.stock}" data-part-id="${part.id}">
                        <button class="quantity-btn increase-select-btn" data-part-id="${part.id}">+</button>
                    </div>
                    <div class="cart-item-price">₱${part.price.toFixed(2)}</div>
                `;
                partsSelection.appendChild(partItem);
            });
            
            // Add event listeners to quantity controls
            document.querySelectorAll('.decrease-select-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const partId = parseInt(e.currentTarget.getAttribute('data-part-id'));
                    const input = document.querySelector(`.select-quantity[data-part-id="${partId}"]`);
                    const currentValue = parseInt(input.value) || 0;
                    if (currentValue > 0) {
                        input.value = currentValue - 1;
                    }
                });
            });
            
            document.querySelectorAll('.increase-select-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const partId = parseInt(e.currentTarget.getAttribute('data-part-id'));
                    const part = partsData.find(p => p.id === partId);
                    const input = document.querySelector(`.select-quantity[data-part-id="${partId}"]`);
                    const currentValue = parseInt(input.value) || 0;
                    if (currentValue < part.stock) {
                        input.value = currentValue + 1;
                    }
                });
            });
            
            requestPartsModal.style.display = 'flex';
        }

        // open submit request modal
        function openSubmitRequestModal() {
            if (currentCart.parts.length === 0) {
                alert('Your cart is empty. Add parts to your request before submitting.');
                return;
            }
            
            // set default required by date to 3 days from now
            const defaultDate = new Date();
            defaultDate.setDate(defaultDate.getDate() + 3);
            document.getElementById('requiredByDate').value = defaultDate.toISOString().split('T')[0];
            
            submitRequestModal.style.display = 'flex';
        }

        // add selected parts to cart
        function addToCart() {
            const jobId = document.getElementById('jobId').value;
            const notes = document.getElementById('requestNotes').value;
            
            if (!jobId) {
                alert('Please enter a Service Job ID');
                return;
            }
            
            currentCart.jobId = jobId;
            currentCart.notes = notes;
            
            // get selected parts and quantities
            const quantityInputs = document.querySelectorAll('.select-quantity');
            quantityInputs.forEach(input => {
                const partId = parseInt(input.getAttribute('data-part-id'));
                const quantity = parseInt(input.value) || 0;
                
                if (quantity > 0) {
                    const part = partsData.find(p => p.id === partId);
                    const existingItem = currentCart.parts.find(item => item.partId === partId);
                    
                    if (existingItem) {
                        existingItem.quantity += quantity;
                    } else {
                        currentCart.parts.push({
                            partId: part.id,
                            name: part.name,
                            sku: part.sku,
                            quantity: quantity,
                            price: part.price
                        });
                    }
                }
            });
            
            updateCartTab();
            
            // reset form
            document.getElementById('jobId').value = '';
            document.getElementById('requestNotes').value = '';
        }

        // update cart quantity
        function updateCartQuantity(partId, change) {
            const item = currentCart.parts.find(item => item.partId === partId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(partId);
                } else {
                    updateCartTab();
                }
            }
        }

        // set cart quantity
        function setCartQuantity(partId, quantity) {
            const item = currentCart.parts.find(item => item.partId === partId);
            if (item) {
                if (quantity <= 0) {
                    removeFromCart(partId);
                } else {
                    item.quantity = quantity;
                    updateCartTab();
                }
            }
        }

        // remove from cart
        function removeFromCart(partId) {
            currentCart.parts = currentCart.parts.filter(item => item.partId !== partId);
            updateCartTab();
        }

        
        function submitRequest() {
            const priority = document.getElementById('requestPriority').value;
            const requiredByDate = document.getElementById('requiredByDate').value;
            const notes = document.getElementById('submitNotes').value;
            
            
            const newRequest = {
                id: generateRequestId(),
                jobId: currentCart.jobId,
                date: new Date().toISOString().split('T')[0],
                status: 'pending',
                priority: priority,
                requiredBy: requiredByDate,
                notes: notes + (currentCart.notes ? '\n\n' + currentCart.notes : ''),
                parts: [...currentCart.parts],
                total: currentCart.parts.reduce((total, item) => total + (item.quantity * item.price), 0)
            };
            
            partsRequests.unshift(newRequest);
            
            
            document.getElementById('successAlert').style.display = 'block';
            
            // reset cart
            currentCart = {
                jobId: "",
                parts: [],
                notes: ""
            };
            
            updateCartTab();
            renderRequestsList();
            
            // close modal after delay
            setTimeout(() => {
                submitRequestModal.style.display = 'none';
                document.getElementById('successAlert').style.display = 'none';
                switchTab('requests');
            }, 2000);
        }

        // search and filters
        function filterParts() {
            const searchTerm = document.querySelector('.search-input').value.toLowerCase();
            const categoryFilter = document.getElementById('categoryFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;
            
            const filteredParts = partsData.filter(part => {
                const matchesSearch = part.name.toLowerCase().includes(searchTerm) || 
                                    part.sku.toLowerCase().includes(searchTerm);
                const matchesCategory = !categoryFilter || part.category === categoryFilter;
                const matchesStatus = !statusFilter || getStockStatus(part.stock, part.minStock) === statusFilter;
                
                return matchesSearch && matchesCategory && matchesStatus;
            });
            
            renderPartsTable(filteredParts);
        }

        // helper functions
        function getStockStatus(stock, minStock) {
            if (stock === 0) return 'out-of-stock';
            if (stock <= minStock) return 'low-stock';
            return 'in-stock';
        }

        function getStatusClass(status) {
            switch(status) {
                case 'in-stock': return 'bg-success';
                case 'low-stock': return 'bg-warning';
                case 'out-of-stock': return 'bg-danger';
                default: return 'bg-info';
            }
        }

        function getRequestStatusClass(status) {
            switch(status) {
                case 'approved': return 'bg-success';
                case 'pending': return 'bg-warning';
                case 'rejected': return 'bg-danger';
                default: return 'bg-info';
            }
        }

        function formatCategory(category) {
            return category.charAt(0).toUpperCase() + category.slice(1);
        }

        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString(undefined, options);
        }

        function generateRequestId() {
            return Math.floor(1000 + Math.random() * 9000);
        }
    </script> -->

    <script type="text/javascript">
        const API_BASE_URL = '../../RepairSystem/backend/api/parts_api.php';
        let partsCurrentPage = 1;
        let partsPageSize = 10;
        let partsSearchTerm = '';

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

        $(document).ready(function() {
            loadParts(1);

            $('#searchInput').on('keyup', function() {
                partsSearchTerm = ($(this).val() || '').toLowerCase().trim();
                partsCurrentPage = 1;
                loadParts(1);
            });

            $(".xp-menubar").on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });

            
            $(".xp-menubar,.body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });

            function loadParts(page = 1) {
                console.log("Attempting to load parts from:", API_BASE_URL);

                const params = new URLSearchParams({
                    action: 'getAllParts',
                    page: String(page),
                    itemsPerPage: String(partsPageSize),
                    search: partsSearchTerm || ''
                });

                $.ajax({
                    url: API_BASE_URL + '?' + params.toString(),
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        console.log("Full API Response:", response);
                        if (response && response.success && response.data) {
                            const payload = response.data; // {parts, currentPage, totalPages, totalItems, itemsPerPage}
                            partsCurrentPage = Number(payload.currentPage) || 1;
                            partsPageSize = Number(payload.itemsPerPage) || partsPageSize;
                            const parts = Array.isArray(payload.parts) ? payload.parts : [];
                            renderParts(parts);
                            updatePartsPaginationInfo(payload.totalItems || 0, (partsCurrentPage - 1) * partsPageSize + 1, (partsCurrentPage - 1) * partsPageSize + parts.length);
                            renderPartsPagination(payload.totalPages || 1);
                        } else {
                            const errorMsg = response?.message || 'Unknown error';
                            console.error("API Error:", errorMsg);
                            $('#partsTableBody').html('<tr><td colspan="5">Error: ' + errorMsg + '</td></tr>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", status, error);
                        $('#partsTableBody').html(
                            '<tr><td colspan="5">Failed to load data. Check console.</td></tr>'
                        );
                    }
                });
            }

            function renderParts(parts) {
                console.log("Rendering parts:", parts);

                const $tableBody = $('#partsTableBody');
                $tableBody.empty();

                if (!Array.isArray(parts)) {
                    console.error("Invalid parts data - expected array:", parts);
                    $tableBody.html('<tr><td colspan="5">Error: Invalid data format</td></tr>');
                    return;
                }

                if (parts.length === 0) {
                    $tableBody.html('<tr><td colspan="6" class="text-center">No parts found</td></tr>');
                    return;
                }

                try {
                    const html = parts.map(part => {
                        return `<tr>
                                    <td>${part.part_id || ''}</td>
                                    <td>${part.part_no || ''}</td>
                                    <td>${part.description || ''}</td>
                                    <td>${part.price || ''}</td>
                                    <td>${part.quantity_stock || ''}</td>
                                </tr>`;
                    }).join('');

                    $('#partsTableBody').html(html);
                    bindPartsEvents();
                } catch (error) {
                    console.error("Error rendering parts:", error);
                    $tableBody.html('<tr><td colspan="5">Error displaying part data</td></tr>');
                }
            }

            function updatePartsPaginationInfo(totalItems, start, end) {
                const $info = $('#partsPaginationInfo');
                if (totalItems === 0) {
                    $info.text('Showing 0 to 0 of 0 entries');
                    return;
                }
                $info.text(`Showing ${start} to ${Math.min(end, totalItems)} of ${totalItems} entries`);
            }

            function renderPartsPagination(totalPages) {
                const $pagination = $('#partsPagination');
                $pagination.empty();

                const prevDisabled = partsCurrentPage === 1 ? 'disabled' : '';
                $pagination.append(`<li class="page-item ${prevDisabled}"><a class="page-link" href="#" data-page="${partsCurrentPage - 1}">Previous</a></li>`);

                const maxVisible = 5;
                let start = Math.max(1, partsCurrentPage - Math.floor(maxVisible / 2));
                let end = Math.min(totalPages, start + maxVisible - 1);
                if (end - start + 1 < maxVisible) start = Math.max(1, end - maxVisible + 1);

                if (start > 1) {
                    $pagination.append(`<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`);
                    if (start > 2) $pagination.append('<li class="page-item disabled"><span class="page-link">...</span></li>');
                }

                for (let i = start; i <= end; i++) {
                    const active = i === partsCurrentPage ? 'active' : '';
                    $pagination.append(`<li class="page-item ${active}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`);
                }

                if (end < totalPages) {
                    if (end < totalPages - 1) $pagination.append('<li class="page-item disabled"><span class="page-link">...</span></li>');
                    $pagination.append(`<li class="page-item"><a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a></li>`);
                }

                if (totalPages < 1) totalPages = 1;
                const nextDisabled = partsCurrentPage === totalPages ? 'disabled' : '';
                $pagination.append(`<li class="page-item ${nextDisabled}"><a class="page-link" href="#" data-page="${partsCurrentPage + 1}">Next</a></li>`);

                $pagination.find('.page-link').on('click', function(e) {
                    e.preventDefault();
                    const page = parseInt($(this).data('page'));
                    if (!isNaN(page) && page !== partsCurrentPage) {
                        partsCurrentPage = page;
                        loadParts(partsCurrentPage);
                    }
                });
            }

            function bindPartsEvents() {
                //edit parts
                $('.edit-part').click(function() {
                    const partId = $(this).data('id');

                    $.ajax({
                        url: API_BASE_URL + '?action=getPartsById&id=' + partId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            if (response && response.success) {
                                $('#edit_part_id').val(response.data.part_id);
                                $('#edit_part_no').val(response.data.part_no);
                                $('#edit_description').val(response.data.description);
                                $('#edit_price').val(response.data.price);
                                $('#edit_qty').val(response.data.quantity_stock);
                            }
                        }
                    });
                });

                //delete part
                $('.delete-part').click(function() {
                    $('#delete_part_id').val($(this).data('id'));
                    $('#deletePartModal').modal('show');
                });
            }

            $.fn.serializeObject = function() {
                const arr = $(this).serializeArray();
                const obj = {};
                for (let item of arr) {
                    obj[item.name] = item.value;
                }
                return obj;
            }

            //add parts submit get and data
            $('#addPartsForm').submit(function(e) {
                e.preventDefault();

                const partsData = {
                    parts_no: $('input[name="parts_no"]').val(),
                    description: $('textarea[name="description"]').val(),
                    price: $('input[name="price"]').val(),
                    quantity_stock: $('input[name="quantity_stock"]').val()
                };

                $.ajax({
                    url: API_BASE_URL + '?action=addPart',
                    type: 'POST',
                    data: JSON.stringify(partsData),
                    contentType: 'application/json',
                    success: function(response) {
                        if (response && response.success) {
                            $('#addPartModal').modal('hide');
                            $('#addPartsForm')[0].reset();
                            loadParts();
                            showAlert('success', 'Parts added successfully');
                        } else {
                            alert('Error adding parts: ' + (response?.message || 'Unknown error'));
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            });

            $('#editPartsForm').submit(function(e) {
                e.preventDefault();

                const formData = $(this).serializeArray().reduce((obj, item) => {
                    obj[item.name] = item.value;
                    return obj;
                }, {});

                $.ajax({
                    url: API_BASE_URL + '?action=updatePart',
                    type: 'POST',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function(response) {
                        if (response && response.success) {
                            $('#editPartModal').modal('hide');
                            $('#editPartsForm')[0].reset();
                            loadParts();
                            showAlert('success', 'Part updated successfully');
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            });

            $('#deletePartsForm').submit(function(e) {
                e.preventDefault();
                const partId = $('#delete_part_id').val();

                $.ajax({
                    url: API_BASE_URL + '?action=deletePart&id=' + partId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.success) {
                            $('#deletePartModal').modal('hide');
                            $('#deletePartsForm')[0].reset();
                            loadParts();
                            showAlert('success', 'Part deleted successfully');
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            });

        });
    </script>
</body>
</html>