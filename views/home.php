<?php
require_once __DIR__ . '/../bootstrap.php';
session_start();
require __DIR__ . '/../backend/handlers/authHandler.php';
$auth = new AuthHandler();
$userSession = $auth->requireAuth('both');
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
        }

        .table th {
            background: #f8f9fa;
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

            $totalCustomers = 5;
            $totalAmount = 14400.00;
            $totalServices = 12;
            $totalTechnicians = 3;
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
                                <h5>Total Revenue</h5>
                                <h2>₱<?php echo number_format($totalAmount, 2); ?></h2>
                                <div class="growth">+₱1,200 this month</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card-box d-flex align-items-center">
                            <span class="material-icons card-icon">build_circle</span>
                            <div>
                                <h5>Services Completed</h5>
                                <h2><?php echo $totalServices; ?></h2>
                                <div class="growth">+4 today</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card-box d-flex align-items-center">
                            <span class="material-icons card-icon">engineering</span>
                            <div>
                                <h5>Technicians</h5>
                                <h2><?php echo $totalTechnicians; ?></h2>
                                <div class="growth">Active now</div>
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
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2025-09-25</td>
                                        <td>Jun Antoni Reus Indino</td>
                                        <td>Washing Machine Repair</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                        <td>₱2,500</td>
                                    </tr>
                                    <tr>
                                        <td>2025-09-24</td>
                                        <td>Era Dumangcas</td>
                                        <td>Aircon Maintenance</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                        <td>₱1,800</td>
                                    </tr>
                                    <tr>
                                        <td>2025-09-23</td>
                                        <td>James Omosay</td>
                                        <td>Refrigerator Repair</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                        <td>₱3,200</td>
                                    </tr>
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

        // Revenue
        const ctxRevenue = document.getElementById('revenueChart');
        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue',
                    data: [3000, 4500, 4000, 5200, 6100, 7200],
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Pie Chart
        const ctxService = document.getElementById('serviceChart');
        new Chart(ctxService, {
            type: 'doughnut',
            data: {
                labels: ['Aircon', 'Washing Machine', 'Refrigerator'],
                datasets: [{
                    data: [35, 25, 20],
                    backgroundColor: ['#28a745', '#ffc107', '#17a2b8']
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