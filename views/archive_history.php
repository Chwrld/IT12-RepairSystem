<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Archive History</title>
    <link rel="shortcut Icon" href="../img/Repair.png" type="image/x-icon">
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
        
        /* Main Content */
        #content {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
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
            background: #007bff;
            color: white;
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
        
        /* Badge Styles */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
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
        
        /* Action Buttons */
        .btn-action {
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.55rem;
            transition: all 0.3s;
            margin-right: 5px;
        }
        
        .btn-view {
            color: gray;
        }
        
        .btn-complete {
            color: green;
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
        
        /* archive styles*/
        .archive-table th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            white-space: nowrap;
        }

        .archive-table td {
            vertical-align: middle;
            white-space: nowrap;
        }

        .archive-table .id-column {
            width: 120px;
        }

        .archive-table .type-column {
            width: 100px;
        }

        .archive-table .description-column {
            min-width: 300px;
            white-space: normal;
        }

        .description-content {
            line-height: 1.4;
        }

        .description-content .main-text {
            font-size: 1rem;
            font-weight: 200;
            margin-bottom: 4px;
            color: var(--text);
        }

        .description-content .sub-text {
            font-size: 0.85rem;
            color: #6c757d;
            line-height: 1.3;
        }

        .activity-log-content {
            flex-grow: 1;
        }

        .activity-log-message {
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--text);
        }

        .activity-log-details {
            font-size: 0.85rem;
            color: #6c757d;
            line-height: 1.4;
        }

        .activity-log-time {
            font-size: 0.8rem;
            color: #adb5bd;
            white-space: nowrap;
            margin-left: 15px;
        }

        .activity-log-empty {
            padding: 40px 20px;
            text-align: center;
            color: #6c757d;
        }

        .activity-log-empty .material-icons {
            font-size: 48px;
            margin-bottom: 15px;
            color: #dee2e6;
        }

        .activity-log-filter {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .activity-log-filter .btn {
            font-size: 0.8rem;
            padding: 5px 10px;
        }

        /*  type Badges */
        .badge-transaction {
            color: #007bff;
        }
        
        .badge-customer {
            color: #28a745;
        }
        
        .badge-parts {
            color: #ffc107;
        }
        
        /* pagination Styles */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-top: 1px solid #dee2e6;
            background-color: #f8f9fa;
            border-radius: 0 0 14px 14px;
        }
        
        .pagination-info {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .pagination-info .font-weight-bold {
            font-weight: 600;
            color: var(--text);
        }
        
        .pagination {
            margin: 0;
        }
        
        .pagination .page-link {
            color: #242424ff;
            border-color: #dee2e6;
            font-size: 0.9rem;
            padding: 6px 12px;
            border-radius: 4px;
        }

        .pagination .page-item.active .page-link {
            background-color: #242424ff;
            border-color: #242424ff;
            color: #fff;
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #f8f9fa;
        }
        
        .pagination .page-link:hover {
            background-color: #e9ecef;
            border-color: #dee2e6;
            color: #242424ff;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #content {
                margin-left: 0;
                width: 100%;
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
            
            .pagination-container {
                flex-direction: column;
                gap: 15px;
                text-align: center;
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
            
            .activity-log-filter {
                flex-direction: column;
            }
            
            .pagination .page-link {
                padding: 4px 8px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper ml-2 mr-2">
        <div class="body-overlay"></div>

        <!-- Sidebar -->
        <?php include __DIR__ . '/../layout/sidebar.php'; ?>

        <div id="content">
            <!-- Top Navbar -->
            <?php
            $pageTitle = ' History';
            $breadcrumb = 'Archive';
            include __DIR__ . '/../layout/navbar.php';
            ?>

            <div class="content-area">
                <!-- tabs -->
                <div class="tabs">
                    <div class="tab active" data-tab="activity">Activity Log</div>
                    <div class="tab" data-tab="archive">Archived Records</div>
                </div>
                
                <!-- activity log tab -->
                <div class="tab-content active" id="activityTab">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Activity Log</h5>
                            <div class="header-actions">
                                <div class="search-box">
                                    <span class="material-icons search-icon">search</span>
                                    <input type="text" class="form-control" id="searchActivity" placeholder="Search activities...">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="activity-log-filter">
                                <button class="btn btn-outline-primary active" data-filter="all">All Activities</button>
                                <button class="btn btn-outline-primary" data-filter="transaction">Transactions</button>
                                <button class="btn btn-outline-primary" data-filter="customer">Customers</button>
                                <button class="btn btn-outline-primary" data-filter="parts">Parts</button>
                            </div>
                            <div class="activity-log-list" id="activityLogList">
                                <!-- activity logs will be populated by JavaScript -->
                            </div>
                            
                            <!-- Activity Log Pagination -->
                            <div class="pagination-container" id="activityPaginationContainer">
                                <div class="pagination-info" id="activityPaginationInfo">
                                    Showing <span class="font-weight-bold">0</span> to <span class="font-weight-bold">0</span> of <span class="font-weight-bold">0</span> entries
                                </div>
                                <nav aria-label="Activity log navigation">
                                    <ul class="pagination pagination-sm mb-0" id="activityPagination">
                                        <!-- Pagination will be generated by JavaScript -->
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- archive records tab -->
                <div class="tab-content" id="archiveTab">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Archived Records</h5>
                            <div class="header-actions">
                                <div class="search-box">
                                    <span class="material-icons search-icon">search</span>
                                    <input type="text" class="form-control" id="searchArchive" placeholder="Search archived records...">
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover archive-table mb-0">
                                    <thead>
                                        <tr>
                                            <th class="id-column">ID</th>
                                            <th class="type-column">Type</th>
                                            <th class="description-column">Description</th>
                                        </tr>
                                    </thead>
                                    <tbody id="archiveTableBody">
                                    </tbody>
                                </table>
                                
                                <!-- archive Records Pagination -->
                                <div class="pagination-container" id="archivePaginationContainer">
                                    <div class="pagination-info" id="archivePaginationInfo">
                                        Showing <span class="font-weight-bold">0</span> to <span class="font-weight-bold">0</span> of <span class="font-weight-bold">0</span> entries
                                    </div>
                                    <nav aria-label="Archive navigation">
                                        <ul class="pagination pagination-sm mb-0" id="archivePagination">
                                            <!-- Pagination will be generated by JavaScript -->
                                        </ul>
                                    </nav>
                                </div>
                            </div>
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
            // sample data for demonstration
            const activityLogData = [
                { id: 1, type: 'transaction', icon: 'archive', message: 'Transaction TRX-2024-001 was archived', details: 'Archived by: admin • Record: Jun Antoni Reus Indino (Samsung Washing Machine)', time: '2 hours ago' },
                { id: 2, type: 'customer', icon: 'restore', message: 'Customer CUST-2024-005 was restored', details: 'Restored by: manager • Record: Era Dumangcas', time: '1 day ago' },
                { id: 3, type: 'parts', icon: 'delete', message: 'Part PART-2024-012 was permanently deleted', details: 'Deleted by: admin • Record: LCD Screen', time: '3 days ago' },
                { id: 4, type: 'transaction', icon: 'archive', message: 'Transaction TRX-2024-008 was archived', details: 'Archived by: manager • Record: John Doe (iPhone Screen Repair)', time: '1 week ago' },
                { id: 5, type: 'customer', icon: 'restore', message: 'Customer CUST-2024-003 was restored', details: 'Restored by: admin • Record: Maria Santos', time: '2 weeks ago' },
                { id: 6, type: 'parts', icon: 'archive', message: 'Part PART-2024-015 was archived', details: 'Archived by: manager • Record: Laptop Keyboard', time: '3 weeks ago' },
                { id: 7, type: 'transaction', icon: 'restore', message: 'Transaction TRX-2024-010 was restored', details: 'Restored by: admin • Record: Jane Smith (Laptop Repair)', time: '1 month ago' },
                { id: 8, type: 'customer', icon: 'archive', message: 'Customer CUST-2024-007 was archived', details: 'Archived by: manager • Record: Robert Johnson', time: '1 month ago' },
                { id: 9, type: 'parts', icon: 'restore', message: 'Part PART-2024-018 was restored', details: 'Restored by: admin • Record: Power Supply Unit', time: '2 months ago' },
                { id: 10, type: 'transaction', icon: 'delete', message: 'Transaction TRX-2024-015 was permanently deleted', details: 'Deleted by: manager • Record: Michael Brown (Phone Repair)', time: '2 months ago' },
                { id: 11, type: 'customer', icon: 'delete', message: 'Customer CUST-2024-009 was permanently deleted', details: 'Deleted by: admin • Record: Sarah Wilson', time: '3 months ago' },
                { id: 12, type: 'parts', icon: 'delete', message: 'Part PART-2024-022 was permanently deleted', details: 'Deleted by: manager • Record: RAM Module', time: '3 months ago' }
            ];

            const archiveData = [
                { id: 'TRX-2024-001', type: 'transaction', mainText: 'Jun Antoni Reus Indino', subText: 'Samsung Washing Machine - ₱2,000.00' },
                { id: 'CUST-2024-005', type: 'customer', mainText: 'Era Dumangcas', subText: 'Contact: 0912-345-6789 • Email: era.dumangcas@example.com' },
                { id: 'PART-2024-012', type: 'parts', mainText: 'LCD Screen', subText: 'Price: ₱3,500.00 • Stock: 5 units' },
                { id: 'TRX-2024-008', type: 'transaction', mainText: 'John Doe', subText: 'iPhone Screen Repair - ₱1,500.00' },
                { id: 'CUST-2024-003', type: 'customer', mainText: 'Maria Santos', subText: 'Contact: 0917-123-4567 • Email: maria.santos@example.com' },
                { id: 'PART-2024-015', type: 'parts', mainText: 'Laptop Keyboard', subText: 'Price: ₱800.00 • Stock: 12 units' },
                { id: 'TRX-2024-010', type: 'transaction', mainText: 'Jane Smith', subText: 'Laptop Repair - ₱3,200.00' },
                { id: 'CUST-2024-007', type: 'customer', mainText: 'Robert Johnson', subText: 'Contact: 0918-987-6543 • Email: robert.johnson@example.com' },
                { id: 'PART-2024-018', type: 'parts', mainText: 'Power Supply Unit', subText: 'Price: ₱1,200.00 • Stock: 8 units' },
                { id: 'TRX-2024-015', type: 'transaction', mainText: 'Michael Brown', subText: 'Phone Repair - ₱900.00' },
                { id: 'CUST-2024-009', type: 'customer', mainText: 'Sarah Wilson', subText: 'Contact: 0919-456-7890 • Email: sarah.wilson@example.com' },
                { id: 'PART-2024-022', type: 'parts', mainText: 'RAM Module', subText: 'Price: ₱2,500.00 • Stock: 15 units' },
                { id: 'TRX-2024-020', type: 'transaction', mainText: 'David Lee', subText: 'Tablet Repair - ₱1,800.00' },
                { id: 'CUST-2024-012', type: 'customer', mainText: 'Lisa Garcia', subText: 'Contact: 0915-111-2222 • Email: lisa.garcia@example.com' },
                { id: 'PART-2024-025', type: 'parts', mainText: 'Motherboard', subText: 'Price: ₱4,500.00 • Stock: 3 units' }
            ];

            // Pagination settings
            const itemsPerPage = 10;
            let currentActivityPage = 1;
            let currentArchivePage = 1;
            let filteredActivityData = [...activityLogData];
            let filteredArchiveData = [...archiveData];

            // Initialize
            initializeActivityLog();
            initializeArchiveTable();

            // Sidebar 
            $(".xp-menubar").on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });

            $(".xp-menubar,.body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });

            // Tab
            $('.tab').on('click', function() {
                const tabId = $(this).data('tab');
                
                // Update active tab
                $('.tab').removeClass('active');
                $(this).addClass('active');
                
                // Show corresponding content
                $('.tab-content').removeClass('active');
                $(`#${tabId}Tab`).addClass('active');
            });

            // Activity Log Filtering
            $('.activity-log-filter .btn').on('click', function() {
                const filter = $(this).data('filter');
                
                // Update active button
                $('.activity-log-filter .btn').removeClass('active');
                $(this).addClass('active');
                
                // Filter activity log items
                if (filter === 'all') {
                    filteredActivityData = [...activityLogData];
                } else {
                    filteredActivityData = activityLogData.filter(item => item.type === filter);
                }
                
                currentActivityPage = 1;
                renderActivityLog();
            });

            // Search functionality
            $('#searchArchive').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                
                if (searchTerm === '') {
                    filteredArchiveData = [...archiveData];
                } else {
                    filteredArchiveData = archiveData.filter(item => 
                        item.id.toLowerCase().includes(searchTerm) ||
                        item.mainText.toLowerCase().includes(searchTerm) ||
                        item.subText.toLowerCase().includes(searchTerm)
                    );
                }
                
                currentArchivePage = 1;
                renderArchiveTable();
            });

            $('#searchActivity').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                
                if (searchTerm === '') {
                    filteredActivityData = [...activityLogData];
                } else {
                    filteredActivityData = activityLogData.filter(item => 
                        item.message.toLowerCase().includes(searchTerm) ||
                        item.details.toLowerCase().includes(searchTerm)
                    );
                }
                
                currentActivityPage = 1;
                renderActivityLog();
            });

            // Pagination event handlers
            $(document).on('click', '.activity-page-link', function(e) {
                e.preventDefault();
                const page = parseInt($(this).data('page'));
                if (page !== currentActivityPage) {
                    currentActivityPage = page;
                    renderActivityLog();
                }
            });

            $(document).on('click', '.archive-page-link', function(e) {
                e.preventDefault();
                const page = parseInt($(this).data('page'));
                if (page !== currentArchivePage) {
                    currentArchivePage = page;
                    renderArchiveTable();
                }
            });

            // Functions
            function initializeActivityLog() {
                renderActivityLog();
            }

            function initializeArchiveTable() {
                renderArchiveTable();
            }

            function renderActivityLog() {
                const startIndex = (currentActivityPage - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                const currentItems = filteredActivityData.slice(startIndex, endIndex);
                const totalPages = Math.ceil(filteredActivityData.length / itemsPerPage);

                // Render activity log items
                let activityHtml = '';
                if (currentItems.length === 0) {
                    activityHtml = `
                        <div class="activity-log-empty">
                            <span class="material-icons">inbox</span>
                            <p>No activities found</p>
                        </div>
                    `;
                } else {
                    currentItems.forEach(item => {
                        activityHtml += `
                            <div class="activity-log-item" data-type="${item.type}">
                                <div class="activity-log-icon ${item.icon}">
                                    <span class="material-icons">${getIconForType(item.type, item.icon)}</span>
                                </div>
                                <div class="activity-log-content">
                                    <div class="activity-log-message">${item.message}</div>
                                    <div class="activity-log-details">${item.details}</div>
                                </div>
                                <div class="activity-log-time">${item.time}</div>
                            </div>
                        `;
                    });
                }
                $('#activityLogList').html(activityHtml);

                // Update pagination info
                const startItem = filteredActivityData.length > 0 ? startIndex + 1 : 0;
                const endItem = Math.min(startIndex + itemsPerPage, filteredActivityData.length);
                $('#activityPaginationInfo').html(`
                    Showing <span class="font-weight-bold">${startItem}</span> to <span class="font-weight-bold">${endItem}</span> of <span class="font-weight-bold">${filteredActivityData.length}</span> entries
                `);

                // Render pagination
                renderPagination('activityPagination', currentActivityPage, totalPages, 'activity');
            }

            function renderArchiveTable() {
                const startIndex = (currentArchivePage - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                const currentItems = filteredArchiveData.slice(startIndex, endIndex);
                const totalPages = Math.ceil(filteredArchiveData.length / itemsPerPage);

                // Render table rows
                let tableHtml = '';
                if (currentItems.length === 0) {
                    tableHtml = `
                        <tr>
                            <td colspan="3" class="text-center py-4">
                                <span class="material-icons d-block mb-2" style="font-size: 48px; color: #dee2e6;">inbox</span>
                                No archived records found
                            </td>
                        </tr>
                    `;
                } else {
                    currentItems.forEach(item => {
                        tableHtml += `
                            <tr data-type="${item.type}">
                                <td class="id-column"><strong>${item.id}</strong></td>
                                <td class="type-column"><span class="badge badge-${item.type} archive-badge">${capitalizeFirst(item.type)}</span></td>
                                <td class="description-column">
                                    <div class="description-content">
                                        <div class="main-text">${item.mainText}</div>
                                        <div class="sub-text">${item.subText}</div>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                }
                $('#archiveTableBody').html(tableHtml);

                // Update pagination info
                const startItem = filteredArchiveData.length > 0 ? startIndex + 1 : 0;
                const endItem = Math.min(startIndex + itemsPerPage, filteredArchiveData.length);
                $('#archivePaginationInfo').html(`
                    Showing <span class="font-weight-bold">${startItem}</span> to <span class="font-weight-bold">${endItem}</span> of <span class="font-weight-bold">${filteredArchiveData.length}</span> entries
                `);

                // Render pagination
                renderPagination('archivePagination', currentArchivePage, totalPages, 'archive');
            }

            function renderPagination(elementId, currentPage, totalPages, type) {
                let paginationHtml = '';
                
                // Previous button
                if (currentPage > 1) {
                    paginationHtml += `<li class="page-item"><a class="page-link ${type}-page-link" href="#" data-page="${currentPage - 1}">Previous</a></li>`;
                } else {
                    paginationHtml += `<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">Previous</a></li>`;
                }

                // Page numbers
                const maxVisiblePages = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
                
                // Adjust if we're at the end
                if (endPage - startPage + 1 < maxVisiblePages) {
                    startPage = Math.max(1, endPage - maxVisiblePages + 1);
                }
                
                // First page and ellipsis if needed
                if (startPage > 1) {
                    paginationHtml += `<li class="page-item"><a class="page-link ${type}-page-link" href="#" data-page="1">1</a></li>`;
                    if (startPage > 2) {
                        paginationHtml += `<li class="page-item disabled"><a class="page-link" href="#">...</a></li>`;
                    }
                }
                
                // Page numbers
                for (let i = startPage; i <= endPage; i++) {
                    if (i === currentPage) {
                        paginationHtml += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
                    } else {
                        paginationHtml += `<li class="page-item"><a class="page-link ${type}-page-link" href="#" data-page="${i}">${i}</a></li>`;
                    }
                }
                
                // Last page and ellipsis if needed
                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) {
                        paginationHtml += `<li class="page-item disabled"><a class="page-link" href="#">...</a></li>`;
                    }
                    paginationHtml += `<li class="page-item"><a class="page-link ${type}-page-link" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
                }
                
                // Next button
                if (currentPage < totalPages) {
                    paginationHtml += `<li class="page-item"><a class="page-link ${type}-page-link" href="#" data-page="${currentPage + 1}">Next</a></li>`;
                } else {
                    paginationHtml += `<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">Next</a></li>`;
                }
                
                $(`#${elementId}`).html(paginationHtml);
            }

            function getIconForType(type, action) {
                if (type === 'transaction') return '';
                if (type === 'customer') return '';
                if (type === 'parts') return '';
                return 'help';
            }

            function capitalizeFirst(string) {
                return string.charAt(0).toUpperCase() + string.slice(1);
            }
        });
    </script>
</body>

</html>