<?php
require_once __DIR__ . '/../bootstrap.php';
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/../backend/handlers/authHandler.php';
require_once __DIR__ . '/../backend/handlers/Database.php';
require_once __DIR__ . '/../backend/handlers/customersHandler.php';
require_once __DIR__ . '/../backend/handlers/staffsHandler.php';
require_once __DIR__ . '/../backend/handlers/transactionHandler.php';

$auth = new AuthHandler();
$userSession = $auth->requireAuth('admin');

// Initialize variables with default values
$totalCustomers = 0;
$totalAmount = 0;
$totalServices = 0;
$totalTechnicians = 0;
$monthlyData = [];
$serviceBreakdown = [];
$recentActivities = [];

try {
    // Initialize Database connection
    $db = new Database();
    $conn = $db->getConnection();

    // Initialize handlers
    $customerHandler = new CustomerHandler($conn);
    $staffsHandler = new StaffsHandler($conn);
    $transactionHandler = new TransactionHandler($conn);

    // Fetch real data
    $totalCustomers = $customerHandler->getTotalCustomers();
    $totalAmount = $transactionHandler->getTotalAmount();
    $totalServices = $transactionHandler->getTotalServices();
    $totalTechnicians = $staffsHandler->getTotalTechnicians();

    // Fetch monthly trends
    $monthlyData = $transactionHandler->getMonthlyTransactions(6);

    // Fetch service breakdown
    $serviceBreakdown = $transactionHandler->getServiceTypeBreakdown();

    // Fetch recent activities
    $recentActivities = $transactionHandler->getRecentActivities(5);
} catch (Exception $e) {
    error_log('Dashboard Error: ' . $e->getMessage());
}
$labels = [];
$amounts = [];
$counts = [];
$serviceLabels = [];
$serviceCounts = [];

try {
    // Initialize Database connection
    $db = new Database();
    $conn = $db->getConnection();

    // Initialize handlers
    $customerHandler = new CustomerHandler($conn);
    $staffsHandler = new StaffsHandler($conn);
    $transactionHandler = new TransactionHandler($conn);

    // Fetch real data
    $totalCustomers = $customerHandler->getTotalCustomers() ?? 0;
    $totalAmount = $transactionHandler->getTotalAmount() ?? 0;
    $totalServices = $transactionHandler->getTotalServices() ?? 0;
    $totalTechnicians = $staffsHandler->getTotalTechnicians() ?? 0;
} catch (Exception $e) {
    // Log the error
    error_log('Dashboard Error: ' . $e->getMessage());
    // Continue with default values
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link rel="shortcut Icon" href="../img/Repair.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/custom.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .card-box {
            background: #fff;
            border-radius: 5px;
            padding: 15px;
            padding-bottom: 2px;
            height: 100%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 0;
        }
        
        .card-box h5 {
            text-align: center;
            font-size: 16px;
            font-weight: 500px;
            margin-bottom: 0px;
            color: #666;
            width: 100%;
        }

        .card-box h2 {
            font-size: 35px;
            font-weight: 700;
            margin: 25px 5px;
            color: #28a745;
            text-align: center;
            margin-bottom: 10px;
        }

        .card-icon {
            font-size: 40px;
            margin-right: 16px;
            color: #28a745;
        }

        .growth {
            font-size: 13px;
            font-weight: 500;
            color: #28a745;
            text-align: center;
        }

        .card-content-center {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            width: 100%;
        }

        .card-with-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        table {
            font-size: 14px;
            table-layout: fixed;
            width: 100%;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        .table th {
            background: #f8f9fa;
            padding: 12px;
            font-weight: 500;
            color: #495057;
        }

        .table td {
            padding: 12px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            vertical-align: middle;
        }

        /* column width adjustment */
        .table th:nth-child(1),
        .table td:nth-child(1) {
            width: 12%;
        }

        /* date */
        .table th:nth-child(2),
        .table td:nth-child(2) {
            width: 25%;
        }

        /* customer */
        .table th:nth-child(3),
        .table td:nth-child(3) {
            width: 20%;
        }

        /* service */
        .table th:nth-child(4),
        .table td:nth-child(4) {
            width: 15%;
        }

        /* status */
        .table th:nth-child(5),
        .table td:nth-child(5) {
            width: 15%;
            text-align: right;
        }

        /* amount */
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Staff List Styles */
        .staff-list {
            margin-top: 10px;
        }
        .staff-item {
            display: flex;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .staff-item:last-child {
            border-bottom: none;
        }
        .staff-rank {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #28a745;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            margin-right: 12px;
        }
        .staff-rank-1 {
            background: #ffc107;
        }
        .staff-rank-2 {
            background: #6c757d;
        }
        .staff-rank-3 {
            background: #cd7f32;
        }
        .staff-name {
            font-size: 14px;
            font-weight: 500;
            color: #333;
        }
        .staff-stats {
            font-size: 11px;
            color: #666;
            margin-left: auto;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="body-overlay"></div>

        <?php include __DIR__ . '/../layout/sidebar.php'; ?>

        <div id="content">
           <!-- Top Navbar -->
           <div class="top-navbar">
            <div class="xp-topbar">
                <div class="row align-items-center">
                    <div class="col-2 col-md-1 col-lg-1 order-2 order-md-1 align-self-center">
                        <div class="xp-menubar">
                            <span class="material-icons text-white">signal_cellular_alt</span>
                        </div>
                    </div>
                    <div class="col-10 col-md-11 col-lg-11 order-1 order-md-2">
                        <div class="xp-profilebar text-end">
                            <div class="d-flex align-items-center justify-content-end">
                                <div class="d-flex align-items-center text-white">
                                <span class="material-icons mr-2">account_circle</span>
                                <span class="username"><?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin'; ?></span>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        <!-- Main Content -->
            <div class="main-content p-4">

                <!-- Top KPI Cards -->
                <div class="row mb-4">
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card-box">
                            <div class="card-content-center">
                                <div class="card-with-icon">
                                    <span class="material-icons card-icon">groups</span>
                                </div>
                                <h5>Weekly Customers</h5>
                                <h2><?php echo $totalCustomers; ?></h2>
                                <div class="growth">+2 this week</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card-box">
                            <div class="card-content-center">
                                <div class="card-with-icon">
                                    <span class="material-icons card-icon">payments</span>
                                </div>
                                <h5>Monthly Service Income</h5>
                                <h2>₱<?php echo number_format($totalAmount, 2); ?></h2>
                                <div class="growth">Total Transactions</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card-box">
                            <div class="card-content-center">
                                <div class="card-with-icon">
                                    <span class="material-icons card-icon">build_circle</span>
                                </div>
                                <h5>Top Services</h5>
                                <h2><?php echo $totalServices; ?></h2>
                                <div class="growth">Total repairs</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card-box">
                            <div class="card-content-center">
                                <div class="card-with-icon">
                                    <span class="material-icons card-icon">engineering</span>
                                </div>
                                <h5>Top 3 Performing Staff</h5>
                                <div class="growth">This month</div>
                            </div>
                            <div class="staff-list">
                                <div class="staff-item">
                                    <div class="staff-rank staff-rank-1">1</div>
                                    <div class="staff-name">Era Dumangcas</div>
                                    <div class="staff-stats">42 services</div>
                                </div>
                                <div class="staff-item">
                                    <div class="staff-rank staff-rank-2">2</div>
                                    <div class="staff-name">Ren Indino</div>
                                    <div class="staff-stats">38 services</div>
                                </div>
                                <div class="staff-item">
                                    <div class="staff-rank staff-rank-3">3</div>
                                    <div class="staff-name">James Omosay</div>
                                    <div class="staff-stats">35 services</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="row mb-4">
                    <div class="col-lg-8 mb-3">
                        <div class="card-box">
                            <div class="section-title">Revenue Trend</div>
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-3">
                        <div class="card-box">
                            <div class="section-title">Service Breakdown</div>
                            <canvas id="serviceChart"></canvas>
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
    <script>
        // Sidebar Toggle
        $(".xp-menubar").on('click', function() {
            $('#sidebar').toggleClass('active');
            $('#content').toggleClass('active');
        });

        $(".xp-menubar,.body-overlay").on('click', function() {
            $('#sidebar,.body-overlay').toggleClass('show-nav');
        });

        <?php
        // Fetch monthly data
        $monthlyData = $transactionHandler->getMonthlyTransactions(6);
        $labels = [];
        $amounts = [];
        $counts = [];

        foreach ($monthlyData as $data) {
            $labels[] = date('M Y', strtotime($data['month'] . '-01'));
            $amounts[] = $data['total_amount'];
            $counts[] = $data['transaction_count'];
        }

        // Fetch service breakdown
        $serviceBreakdown = $transactionHandler->getServiceTypeBreakdown();
        $serviceLabels = [];
        $serviceCounts = [];
        $serviceColors = ['#28a745', '#ffc107', '#17a2b8', '#dc3545', '#6c757d'];

        foreach ($serviceBreakdown as $index => $service) {
            $serviceLabels[] = $service['service_type'];
            $serviceCounts[] = $service['count'];
        }
        ?>

        // Transaction Trends
        const ctxRevenue = document.getElementById('revenueChart');
        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Transaction Amount',
                    data: <?php echo json_encode($amounts); ?>,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Number of Services',
                    data: <?php echo json_encode($counts); ?>,
                    borderColor: '#17a2b8',
                    backgroundColor: 'rgba(23, 162, 184, 0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y2'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Transaction Amount (₱)'
                        }
                    },
                    y2: {
                        beginAtZero: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Number of Services'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Monthly Service Trends'
                    },
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });

        // Service Type Breakdown
        const ctxService = document.getElementById('serviceChart');
        new Chart(ctxService, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($serviceLabels); ?>,
                datasets: [{
                    data: <?php echo json_encode($serviceCounts); ?>,
                    backgroundColor: <?php echo json_encode($serviceColors); ?>
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</body>

</html>