<?php
require_once __DIR__ . '/../bootstrap.php';
session_start();
require __DIR__ . '/../backend/handlers/authHandler.php';
$auth = new AuthHandler();
$userSession = $auth->requireAuth('staff'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            color: var(--primary);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-box {
            background: #fff;
            border-radius: 5px;
            padding: 15px;
            height: 100%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }

        .card-box h5 {
            text-align: center;
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 0px;
            color: #666;
            width: 100%;
        }

        .card-box h2 {
            font-size: 35px;
            font-weight: 700;
            margin: 18px;
            color: #28a745;
            text-align: center;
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
            
        /* stats cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }
        
        .stat-card {
            display: flex;
            align-items: center;
        }
        
        /* features section */
        .features-section {
            margin-bottom: 24px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .feature-card {
            padding: 20px;
            border-radius: 14px;
            background: var(--card-bg);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
    
        
       
        
        /* Recent Activity */
        .activity-section {
            margin-bottom: 24px;
        }
        
        table {
            font-size: 14px;
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th {
            background: #f8f9fa;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid var(--border);
        }
        
        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .table tr:hover {
            background-color: rgba(0,0,0,0.02);
        }
        
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .bg-success {
            background-color: var(--success);
            color: white;
        }
        
        .bg-warning {
            background-color: var(--warning);
            color: white;
        }
        
       /* Charts Section - Updated Design */
    .charts-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }
    
    .chart-card {
        padding: 24px;
        border-radius: 15px;
        background: var(--card-bg);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.05);
        
    }

    
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .chart-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--secondary);
    }
    
    .chart-actions {
        display: flex;
        gap: 10px;
    }
    
    .chart-action-btn {
        background: none;
        border: none;
        color: var(--text-light);
        cursor: pointer;
        padding: 5px;
        border-radius: 4px;
        transition: all 0.2s ease;
    }
    
    .chart-action-btn:hover {
        background: rgba(0, 0, 0, 0.05);
        color: var(--text);
    }
    
    .chart-wrapper {
        position: relative;
        height: 300px;
    }
    
    /* Chart-specific styles */
    #serviceReportChart {
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.03) 0%, rgba(40, 167, 69, 0.08) 100%);
        border-radius: 12px;
        padding: 15px;
    }
    
    #workOrderChart {
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.03) 0%, rgba(255, 193, 7, 0.08) 100%);
        border-radius: 12px;
        padding: 15px;
    }
    
    /* Chart legends */
    .chart-legend {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 15px;
        flex-wrap: wrap;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
    }
    
    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
    
    /* Responsive adjustments */
    @media (max-width: 1024px) {
        .charts-container {
            grid-template-columns: 1fr;
        }
        
        .chart-wrapper {
            height: 250px;
        }
    }
    
    @media (max-width: 768px) {
        .chart-card {
            padding: 18px;
        }
        
        .chart-wrapper {
            height: 220px;
        }
        
        .chart-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .chart-actions {
            align-self: flex-end;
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
        
        

        #content {
            width: 100%;
            margin-left: 0;
        }
    }

        /* Mobile menu button */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .charts-container {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
       
            .content-area {
                padding: 16px;
            }
            
            .menu-toggle {
                display: block;
            }
            
        }

        /* Header */
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .user-name {
            font-weight: 500;
        }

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
            color: white;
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
            <!-- Include Navbar -->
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
            <div class="content-area">
               <div class="stats-container">
                    <div class="card-box">
                        <div class="card-content-center">
                            <div class="card-with-icon">
                                <span class="material-icons card-icon">assignment</span>
                            </div>
                            <h5>Assigned Service Reports</h5>
                            <h2>12</h2>
                            <div class="growth">+2 this week</div>
                        </div>
                    </div>
                    
                    <div class="card-box">
                        <div class="card-content-center">
                            <div class="card-with-icon">
                                <span class="material-icons card-icon">pending_actions</span>
                            </div>
                            <h5>Pending Work Orders</h5>
                            <h2>5</h2>
                            <div class="growth">-1 today</div>
                        </div>
                    </div>
                    
                    <div class="card-box">
                        <div class="card-content-center">
                            <div class="card-with-icon">
                                <span class="material-icons card-icon">check_circle</span>
                            </div>
                            <h5>Completed Services</h5>
                            <h2>8</h2>
                            <div class="growth">+4 today</div>
                        </div>
                    </div>
                </div>
                <!-- charts -->
                <div class="charts-container">
                    <div class="chart-card">
                        <div class="section-title">Service Report Trend</div>
                        <canvas id="serviceReportChart"></canvas>
                    </div>
                    <div class="chart-card">
                        <div class="section-title">Work  Status</div>
                        <canvas id="workOrderChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".xp-menubar").on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });

            $(".xp-menubar,.body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });
            $(".body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').removeClass('show-nav');
            });
            initializeCharts();
        });

        function initializeCharts() {
            // Service Report Chart
            const ctxServiceReport = document.getElementById('serviceReportChart');
            if (ctxServiceReport) {
                new Chart(ctxServiceReport, {
                    type: 'line',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                        datasets: [{
                            label: 'Service Reports',
                            data: [5, 8, 6, 10, 12, 8],
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { 
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `Service Reports: ${context.parsed.y}`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

           
            const ctxWorkOrder = document.getElementById('workOrderChart');
            if (ctxWorkOrder) {
                const workOrderData = [8, 5, 3];
                const total = workOrderData.reduce((sum, value) => sum + value, 0);
                
                new Chart(ctxWorkOrder, {
                    type: 'doughnut',
                    data: {
                        labels: ['Completed', 'Pending', 'In Progress'],
                        datasets: [{
                            data: workOrderData,
                            backgroundColor: ['#28a745', '#ffc107', '#17a2b8'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        cutout: '60%',
                        plugins: { 
                            legend: { 
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true,
                                    pointStyle: 'circle'
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed;
                                        const percentage = ((value / total) * 100).toFixed(1);
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        },
                        animation: {
                            animateScale: true,
                            animateRotate: true
                        }
                    }
                });
            }
        }
    </script>
</body>
</html>