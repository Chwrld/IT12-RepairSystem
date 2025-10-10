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
    <title>ServicePro - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            color: var(--primary);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        
        /* Card Box Styles */
        .card-box {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-bottom: 20px;
        }
        
        .card-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .card-box h5 {
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 6px;
            color: var(--text-light);
        }
        
        .card-box h2 {
            font-size: 26px;
            font-weight: 700;
            margin: 0;
            color: var(--primary);
        }
        
        .card-icon {
            font-size: 40px;
            margin-right: 16px;
            color: var(--primary);
        }
        
        .growth {
            font-size: 13px;
            font-weight: 500;
            color: var(--primary);
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        /* Stats Cards */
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
        
        /* Features Section */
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
        
        .feature-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .feature-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        
        .feature-icon {
            background: var(--primary);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .feature-card h3 {
            color: var(--text);
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .feature-card p {
            color: var(--text-light);
            font-size: 0.9rem;
            line-height: 1.5;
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
        
        /* Charts Section */
        .charts-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }
        
        .chart-card {
            padding: 20px;
            border-radius: 14px;
            background: var(--card-bg);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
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
            
            .header {
                padding: 12px 16px;
            }
            
            .content-area {
                padding: 16px;
            }
            
            .menu-toggle {
                display: block;
            }
            
            #content {
                width: 100%;
                margin-left: 0;
            }
            
            #sidebar {
                transform: translateX(-100%);
            }
            
            #sidebar.active {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Include Sidebar -->
        <?php include 'staff_sidebar.php'; ?>

        <div id="content">
            <!-- Header -->
            <div class="header">
                <button class="menu-toggle" id="menuToggle">
                    <span class="material-icons">menu</span>
                </button>
                <h1>Dashboard Overview</h1>
                
            </div>

            <div class="content-area">
                
                <!-- Stats Cards -->
                <div class="stats-container">
                    <div class="card-box stat-card">
                        <span class="material-icons card-icon">assignment</span>
                        <div>
                            <h5>Assigned Service Reports</h5>
                            <h2>12</h2>
                            <div class="growth">+2 this week</div>
                        </div>
                    </div>
                    
                    <div class="card-box stat-card">
                        <span class="material-icons card-icon">pending_actions</span>
                        <div>
                            <h5>Pending Work Orders</h5>
                            <h2>5</h2>
                            <div class="growth">-1 today</div>
                        </div>
                    </div>
                    
                    <div class="card-box stat-card">
                        <span class="material-icons card-icon">check_circle</span>
                        <div>
                            <h5>Completed Services</h5>
                            <h2>8</h2>
                            <div class="growth">+4 today</div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts Section -->
                <div class="charts-container">
                    <div class="chart-card">
                        <div class="section-title">Service Report Trend</div>
                        <canvas id="serviceReportChart"></canvas>
                    </div>
                    <div class="chart-card">
                        <div class="section-title">Work Order Status</div>
                        <canvas id="workOrderChart"></canvas>
                    </div>
                </div>
                
                <!-- Staff Features -->
                <div class="features-section">
                    <div class="section-title">System Capabilities</div>
                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="feature-card-header">
                                <div class="feature-icon">
                                    <span class="material-icons">dashboard</span>
                                </div>
                                <h3>Operational Dashboard</h3>
                            </div>
                            <p>Personal summary of assigned service reports and pending work with performance metrics.</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-card-header">
                                <div class="feature-icon">
                                    <span class="material-icons">groups</span>
                                </div>
                                <h3>Customer Management</h3>
                            </div>
                            <p>View and add customers with limited edit capabilities. Maintain customer records and service history.</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-card-header">
                                <div class="feature-icon">
                                    <span class="material-icons">assignment</span>
                                </div>
                                <h3>Service Reporting</h3>
                            </div>
                            <p>Create and edit service reports. Track job progress and view transaction details for all service assignments.</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-card-header">
                                <div class="feature-icon">
                                    <span class="material-icons">build</span>
                                </div>
                                <h3>Inventory Management</h3>
                            </div>
                            <p>View available parts inventory and submit requests for service job requirements.</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-card-header">
                                <div class="feature-icon">
                                    <span class="material-icons">history</span>
                                </div>
                                <h3>Activity Tracking</h3>
                            </div>
                            <p>Maintain personal accountability with comprehensive activity logs and audit trails.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="activity-section">
                    <div class="card-box">
                        <div class="section-title">Recent Activity</div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Activity</th>
                                    <th>Details</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Today, 10:24 AM</td>
                                    <td>Updated Service Report</td>
                                    <td>Report #4521</td>
                                    <td><span class="badge bg-success">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>Yesterday, 2:15 PM</td>
                                    <td>Added New Customer</td>
                                    <td>101repairshop</td>
                                    <td><span class="badge bg-success">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>2 days ago</td>
                                    <td>Parts Request</td>
                                    <td>Job #3876</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                </tr>
                                <tr>
                                    <td>3 days ago</td>
                                    <td>Completed Service</td>
                                    <td>Report #4412</td>
                                    <td><span class="badge bg-success">Completed</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple navigation functionality
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('#sidebar .components li a');
            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.getElementById('sidebar');
            
            // Mobile menu toggle
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
            
            // Set active link
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    // Remove active class from all links
                    navLinks.forEach(item => item.parentElement.classList.remove('active'));
                    
                    // Add active class to clicked link
                    this.parentElement.classList.add('active');
                    
                    // Close sidebar on mobile after clicking a link
                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('active');
                    }
                });
            });

            // Service Report Chart
            const ctxServiceReport = document.getElementById('serviceReportChart');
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
                    plugins: { legend: { display: false } }
                }
            });

            // Work Order Chart
            const ctxWorkOrder = document.getElementById('workOrderChart');
            new Chart(ctxWorkOrder, {
                type: 'doughnut',
                data: {
                    labels: ['Completed', 'Pending', 'In Progress'],
                    datasets: [{
                        data: [8, 5, 3],
                        backgroundColor: ['#28a745', '#ffc107', '#17a2b8']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        });
    </script>
</body>
</html>