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
        
        .search-box {
            min-width: 250px;
        }
        
        .search-box .form-control {
            height: 38px;
            padding: 8px 12px;
            font-size: 14px;
            border: 1px solid var(--border);
            border-radius: 6px;
            transition: border-color 0.3s;
        }
        
        .search-box .form-control:focus {
            outline: none;
            border-color: var(--primary);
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

        .archive-table .date-column {
            width: 100px;
        }

        .archive-table .user-column {
            width: 100px;
        }

        .archive-table .actions-column {
            width: 120px;
            text-align: center;
        }

        .description-content {
            line-height: 1.2;
        }

        .description-content .main-text {
            font-weight: 500;
            margin-bottom: 2px;
        }

        .description-content .sub-text {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .archive-badge {
            font-size: 0.75rem;
            padding: 3px 8px;
        }

        /* Fixed Action Buttons */
        .action-btns {
            display: flex;
            gap: 5px;
            justify-content: center;
            align-items: center;
        }

        .action-btns .btn {
            padding: 6px 8px;
            font-size: 0.75rem;
            min-width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .action-btns .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .action-btns .btn-success {
            background-color: #28a745;
            border: none;
        }

        .action-btns .btn-success:hover {
            background-color: #218838;
        }

        .action-btns .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .action-btns .btn-danger:hover {
            background-color: #c82333;
        }

        .action-btns .material-icons {
            font-size: 16px;
            margin: 0;
        }

        .filter-bar {
            background: #f8f9fa;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        /* Activity Log Styles */
        .activity-log-item {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: flex-start;
        }

        .activity-log-item:last-child {
            border-bottom: none;
        }

        .activity-log-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .activity-log-icon.archive {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .activity-log-icon.restore {
            background-color: #e8f5e9;
            color: #388e3c;
        }

        .activity-log-icon.delete {
            background-color: #ffebee;
            color: #d32f2f;
        }

        .activity-log-content {
            flex-grow: 1;
        }

        .activity-log-message {
            margin-bottom: 5px;
            font-weight: 500;
        }

        .activity-log-details {
            font-size: 0.85rem;
            color: #6c757d;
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
        }

        .activity-log-filter .btn {
            font-size: 0.8rem;
            padding: 5px 10px;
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

            /* Responsive table actions */
            .archive-table .actions-column {
                width: 100px;
            }

            .action-btns {
                gap: 3px;
            }

            .action-btns .btn {
                padding: 4px 6px;
                min-width: 28px;
                height: 28px;
            }

            .action-btns .material-icons {
                font-size: 14px;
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

            /* Mobile table actions */
            .archive-table .actions-column {
                width: 80px;
            }

            .action-btns {
                flex-direction: column;
                gap: 2px;
            }

            .action-btns .btn {
                padding: 3px 5px;
                min-width: 24px;
                height: 24px;
            }

            .action-btns .material-icons {
                font-size: 12px;
            }
            }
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
                                    <input type="text" id="searchActivity" placeholder="Search activities..." class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="activity-log-filter">
                                <button class="btn btn-outline-primary active" data-filter="all">All Activities</button>
                                <button class="btn btn-outline-primary" data-filter="archive">Archives</button>
                                <button class="btn btn-outline-primary" data-filter="restore">Restores</button>
                                <button class="btn btn-outline-primary" data-filter="delete">Deletions</button>
                            </div>
                            <div class="activity-log-list" id="activityLogList">
                                <!-- activity logs -->
                                <div class="activity-log-item">
                                    <div class="activity-log-icon archive">
                                        <span class="material-icons">archive</span>
                                    </div>
                                    <div class="activity-log-content">
                                        <div class="activity-log-message">Transaction TRX-2024-001 was archived</div>
                                        <div class="activity-log-details">Archived by: admin • Record: Jun Antoni Reus Indino (Samsung Washing Machine)</div>
                                    </div>
                                    <div class="activity-log-time">2 hours ago</div>
                                </div>
                                <div class="activity-log-item">
                                    <div class="activity-log-icon restore">
                                        <span class="material-icons">restore</span>
                                    </div>
                                    <div class="activity-log-content">
                                        <div class="activity-log-message">Customer CUST-2024-005 was restored</div>
                                        <div class="activity-log-details">Restored by: manager • Record: Era Dumangcas</div>
                                    </div>
                                    <div class="activity-log-time">1 day ago</div>
                                </div>
                                <div class="activity-log-item">
                                    <div class="activity-log-icon delete">
                                        <span class="material-icons">delete</span>
                                    </div>
                                    <div class="activity-log-content">
                                        <div class="activity-log-message">Service SRV-2024-012 was permanently deleted</div>
                                        <div class="activity-log-details">Deleted by: admin • Record: LCD Screen Replacement</div>
                                    </div>
                                    <div class="activity-log-time">3 days ago</div>
                                </div>
                                <div class="activity-log-item">
                                    <div class="activity-log-icon archive">
                                        <span class="material-icons">archive</span>
                                    </div>
                                    <div class="activity-log-content">
                                        <div class="activity-log-message">Transaction TRX-2024-008 was archived</div>
                                        <div class="activity-log-details">Archived by: manager • Record: John Doe (iPhone Screen Repair)</div>
                                    </div>
                                    <div class="activity-log-time">1 week ago</div>
                                </div>
                                <div class="activity-log-item">
                                    <div class="activity-log-icon restore">
                                        <span class="material-icons">restore</span>
                                    </div>
                                    <div class="activity-log-content">
                                        <div class="activity-log-message">Service SRV-2024-003 was restored</div>
                                        <div class="activity-log-details">Restored by: admin • Record: Laptop Keyboard Replacement</div>
                                    </div>
                                    <div class="activity-log-time">2 weeks ago</div>
                                </div>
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
                                    <input type="text" id="searchArchive" placeholder="Search archived records..." class="form-control">
                                </div>
                            </div>
                        </div>
                        
                        <!-- filter for archived records -->
                        <div class="filter-bar">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-3">
                                    <label class="form-label mb-0"><strong>Type:</strong></label>
                                    <select class="form-control form-control-sm" id="recordTypeFilter">
                                        <option>All Records</option>
                                        <option>Transactions</option>
                                        <option>Customers</option>
                                        <option>Services</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label mb-0"><strong>Date Range:</strong></label>
                                    <select class="form-control form-control-sm" id="dateRangeFilter">
                                        <option>All Time</option>
                                        <option>Last 7 Days</option>
                                        <option>Last 30 Days</option>
                                        <option>Last 90 Days</option>
                                    </select>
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
                                            <th class="date-column">Archived Date</th>
                                            <th class="user-column">Archived By</th>
                                            <th class="actions-column">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="archiveTableBody">
                                        <!-- sample rows -->
                                        <tr>
                                            <td class="id-column"><strong>TRX-2024-001</strong></td>
                                            <td class="type-column"><span class="badge badge-primary archive-badge">Transaction</span></td>
                                            <td class="description-column">
                                                <div class="description-content">
                                                    <div class="main-text">Jun Antoni Reus Indino</div>
                                                    <div class="sub-text">Samsung Washing Machine - ₱2,000.00</div>
                                                </div>
                                            </td>
                                            <td class="date-column">2024-07-15</td>
                                            <td class="user-column">admin</td>
                                            <td class="actions-column">
                                                <div class="action-btns">
                                                    <button class="btn btn-sm btn-success restore-btn" data-id="TRX-2024-001" data-type="Transaction" title="Restore">
                                                        <span class="material-icons">restore</span>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger delete-btn" data-id="TRX-2024-001" data-type="Transaction" title="Delete Permanently">
                                                        <span class="material-icons">delete</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="id-column"><strong>CUST-2024-005</strong></td>
                                            <td class="type-column"><span class="badge badge-info archive-badge">Customer</span></td>
                                            <td class="description-column">
                                                <div class="description-content">
                                                    <div class="main-text">Era Dumangcas</div>
                                                    <div class="sub-text">Contact: 0912-345-6789 • Email: era.dumangcas@example.com</div>
                                                </div>
                                            </td>
                                            <td class="date-column">2024-07-10</td>
                                            <td class="user-column">manager</td>
                                            <td class="actions-column">
                                                <div class="action-btns">
                                                    <button class="btn btn-sm btn-success restore-btn" data-id="CUST-2024-005" data-type="Customer" title="Restore">
                                                        <span class="material-icons">restore</span>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger delete-btn" data-id="CUST-2024-005" data-type="Customer" title="Delete Permanently">
                                                        <span class="material-icons">delete</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="id-column"><strong>SRV-2024-012</strong></td>
                                            <td class="type-column"><span class="badge badge-warning archive-badge">Service</span></td>
                                            <td class="description-column">
                                                <div class="description-content">
                                                    <div class="main-text">LCD Screen Replacement</div>
                                                    <div class="sub-text">Price: ₱3,500.00 • Duration: 2-3 days</div>
                                                </div>
                                            </td>
                                            <td class="date-column">2024-07-05</td>
                                            <td class="user-column">admin</td>
                                            <td class="actions-column">
                                                <div class="action-btns">
                                                    <button class="btn btn-sm btn-success restore-btn" data-id="SRV-2024-012" data-type="Service" title="Restore">
                                                        <span class="material-icons">restore</span>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger delete-btn" data-id="SRV-2024-012" data-type="Service" title="Delete Permanently">
                                                        <span class="material-icons">delete</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-between align-items-center p-3 border-top">
                                    <div class="text-muted">
                                        Showing <span class="font-weight-bold">1</span> to <span class="font-weight-bold">10</span> of <span class="font-weight-bold">127</span> entries
                                    </div>
                                    <nav aria-label="Archive navigation">
                                        <ul class="pagination pagination-sm mb-0">
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" tabindex="-1">Previous</a>
                                            </li>
                                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="#">Next</a>
                                            </li>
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
            let rowToDelete, rowToRestore;

            // Sidebar 
            $(".xp-menubar").on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });

            $(".xp-menubar,.body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });

            // Tab switching
            $('.tab').on('click', function() {
                const tabId = $(this).data('tab');
                
                // Update active tab
                $('.tab').removeClass('active');
                $(this).addClass('active');
                
                // Update active tab content
                $('.tab-content').removeClass('active');
                $(`#${tabId}Tab`).addClass('active');
            });

            // Alert notification
            function showAlert(type, message) {
                const alertHtml = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert" 
                         style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                        ${message}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                `;
                $('body').append(alertHtml);

                setTimeout(() => {
                    $('.alert').alert('close');
                }, 5000);
            }

            // Activity Log Filtering
            $('.activity-log-filter .btn').on('click', function() {
                const filter = $(this).data('filter');
                
                // Update active button
                $('.activity-log-filter .btn').removeClass('active');
                $(this).addClass('active');
                
                // Filter activity log items
                $('.activity-log-item').each(function() {
                    const itemType = $(this).find('.activity-log-icon').hasClass('archive') ? 'archive' :
                                    $(this).find('.activity-log-icon').hasClass('restore') ? 'restore' : 'delete';
                    
                    if (filter === 'all' || filter === itemType) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            // Restore record
            $('.restore-btn').on('click', function() {
                const id = $(this).data('id');
                const type = $(this).data('type');
                
                if (confirm(`Are you sure you want to restore ${type} ${id}?`)) {
                    // In a real application, you would make an AJAX call here
                    
                    // Add activity log entry
                    addActivityLog('restore', type, id, 'admin');
                    
                    // Show success message
                    showAlert('success', `${type} ${id} has been restored successfully.`);
                    
                    // Remove the row from the table
                    $(this).closest('tr').fadeOut(300, function() {
                        $(this).remove();
                    });
                }
            });

            // Delete record permanently
            $('.delete-btn').on('click', function() {
                const id = $(this).data('id');
                const type = $(this).data('type');
                
                if (confirm(`Are you sure you want to permanently delete ${type} ${id}? This action cannot be undone.`)) {
                    // In a real application, you would make an AJAX call here
                    
                    // Add activity log entry
                    addActivityLog('delete', type, id, 'admin');
                    
                    // Show success message
                    showAlert('success', `${type} ${id} has been permanently deleted.`);
                    
                    // Remove the row from the table
                    $(this).closest('tr').fadeOut(300, function() {
                        $(this).remove();
                    });
                }
            });

            // Function to add activity log entry
            function addActivityLog(action, type, id, user) {
                const now = new Date();
                const timeString = formatTimeAgo(now);
                
                let iconClass, iconName, message, details;
                
                switch(action) {
                    case 'archive':
                        iconClass = 'archive';
                        iconName = 'archive';
                        message = `${type} ${id} was archived`;
                        details = `Archived by: ${user}`;
                        break;
                    case 'restore':
                        iconClass = 'restore';
                        iconName = 'restore';
                        message = `${type} ${id} was restored`;
                        details = `Restored by: ${user}`;
                        break;
                    case 'delete':
                        iconClass = 'delete';
                        iconName = 'delete';
                        message = `${type} ${id} was permanently deleted`;
                        details = `Deleted by: ${user}`;
                        break;
                }
                
                const activityLogHtml = `
                    <div class="activity-log-item">
                        <div class="activity-log-icon ${iconClass}">
                            <span class="material-icons">${iconName}</span>
                        </div>
                        <div class="activity-log-content">
                            <div class="activity-log-message">${message}</div>
                            <div class="activity-log-details">${details}</div>
                        </div>
                        <div class="activity-log-time">${timeString}</div>
                    </div>
                `;
                
                // Prepend the new activity to the log
                $('#activityLogList').prepend(activityLogHtml);
                
                // Update stats
                updateStats(action);
            }

            // Helper function to format time ago
            function formatTimeAgo(date) {
                const now = new Date();
                const diffMs = now - date;
                const diffMins = Math.floor(diffMs / 60000);
                const diffHours = Math.floor(diffMs / 3600000);
                const diffDays = Math.floor(diffMs / 86400000);
                
                if (diffMins < 1) return 'Just now';
                if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
                if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
                if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
                
                return date.toLocaleDateString();
            }

            // Update stats when actions are performed
            function updateStats(action) {
                // In a real application, you would update these values from the server
                // For demo purposes, we'll just increment the displayed numbers
                const statCards = $('.stat-card');
                
                switch(action) {
                    case 'restore':
                        const restoreNumber = statCards.eq(1).find('.stat-number');
                        restoreNumber.text(parseInt(restoreNumber.text()) + 1);
                        break;
                    case 'delete':
                        const deleteNumber = statCards.eq(2).find('.stat-number');
                        deleteNumber.text(parseInt(deleteNumber.text()) + 1);
                        break;
                }
            }

            // Apply filters for archive table
            $('#applyFilters').on('click', function() {
                // In a real application, you would make an AJAX call here
                // For demo, we'll just show an alert
                showAlert('info', 'Filters applied successfully.');
            });

            // Search functionality
            $('#searchArchive').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                
                $('#archiveTableBody tr').each(function() {
                    const rowText = $(this).text().toLowerCase();
                    if (rowText.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            $('#searchActivity').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                
                $('.activity-log-item').each(function() {
                    const itemText = $(this).text().toLowerCase();
                    if (itemText.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
        });
    </script>
</body>

</html>