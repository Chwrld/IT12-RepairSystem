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
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .card-box h5 {
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #666;
        }

        .card-box h2 {
            font-size: 26px;
            font-weight: 700;
            margin: 0;
            color: #28a745;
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

        /* Column width adjustments */
        .table th:nth-child(1),
        .table td:nth-child(1) {
            width: 12%;
        }

        /* Date */
        .table th:nth-child(2),
        .table td:nth-child(2) {
            width: 25%;
        }

        /* Customer */
        .table th:nth-child(3),
        .table td:nth-child(3) {
            width: 20%;
        }

        /* Service */
        .table th:nth-child(4),
        .table td:nth-child(4) {
            width: 15%;
        }

        /* Status */
        .table th:nth-child(5),
        .table td:nth-child(5) {
            width: 15%;
            text-align: right;
        }

        /* Amount */

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="body-overlay"></div>

        <?php include __DIR__ . '/../layout/sidebar.php'; ?>

        <div id="content">
            <?php
            $pageTitle = 'Dashboard';
            $breadcrumb = 'Dashboard';
            include __DIR__ . '/../layout/navbar.php';
            ?>

            <!-- Main Content -->
            <div class="main-content p-4">

                <!-- Top KPI Cards -->
                <div class="row mb-4">
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card-box d-flex align-items-center">
                            <span class="material-icons card-icon">groups</span>
                            <div>
                                <h5>Total Customers</h5>
                                <h2><?php echo $totalCustomers; ?></h2>
                                <div class="growth">+2 this week</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card-box d-flex align-items-center">
                            <span class="material-icons card-icon">payments</span>
                            <div>
                                <h5>Total Service Income</h5>
                                <h2>₱<?php echo number_format($totalAmount, 2); ?></h2>
                                <div class="growth">Total from all transactions</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card-box d-flex align-items-center">
                            <span class="material-icons card-icon">build_circle</span>
                            <div>
                                <h5>Completed Services</h5>
                                <h2><?php echo $totalServices; ?></h2>
                                <div class="growth">Total repair services done</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card-box d-flex align-items-center">
                            <span class="material-icons card-icon">engineering</span>
                            <div>
                                <h5>Total Technicians</h5>
                                <h2><?php echo $totalTechnicians; ?></h2>
                                <div class="growth">Available staff</div>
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

                <!-- Recent Activity -->
                <div class="row">
                    <div class="col-12">
                        <div class="card-box">
                            <div class="section-title">Recent Activity</div>
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th>Service</th>
                                        <th>Status</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($recentActivities)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No recent activities found</td>
                                        </tr>
                                        <?php else:
                                        foreach ($recentActivities as $activity):
                                            $statusClass = $activity['status'] === 'Completed' ? 'text-light bg-success' : ($activity['status'] === 'Pending' ? 'text-dark bg-warning' : 'text-light bg-secondary');
                                        ?>
                                            <tr>
                                                <td title="<?php echo date('F j, Y', strtotime($activity['date_created'])); ?>">
                                                    <?php echo date('Y-m-d', strtotime($activity['date_created'])); ?>
                                                </td>
                                                <td title="<?php echo htmlspecialchars($activity['customer_name']); ?>">
                                                    <?php echo htmlspecialchars($activity['customer_name']); ?>
                                                </td>
                                                <td title="<?php echo htmlspecialchars($activity['service_type']); ?>">
                                                    <?php echo htmlspecialchars($activity['service_type']); ?>
                                                </td>
                                                <td>
                                                    <span class="badge <?php echo $statusClass; ?>">
                                                        <?php echo htmlspecialchars($activity['status']); ?>
                                                    </span>
                                                </td>
                                                <td class="text-end">₱<?php echo number_format($activity['amount'], 2); ?></td>
                                            </tr>
                                    <?php endforeach;
                                    endif; ?>
                                </tbody>
                            </table>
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