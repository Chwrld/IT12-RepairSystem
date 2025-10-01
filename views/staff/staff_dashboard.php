<?php
session_start();
require __DIR__ . '/../../backend/handlers/authHandler.php';

$auth = new AuthHandler();
$userSession = $auth->requireAuth('employee');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #27ae60;
            --secondary-color: #2ecc71;
            --accent-color: #3498db;
            --warning-color: #f39c12;
            --light-bg: #f8f9fa;
            --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --hover-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }
        
        body {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            backdrop-filter: blur(10px);
            margin-top: 20px;
            padding: 30px;
        }
        
        .welcome-section {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
        }
        
        .welcome-section h2 {
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .session-info {
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 15px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 0.9em;
            margin-top: 10px;
        }
        
        .dashboard-card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            margin-bottom: 20px;
            height: 100%;
            background: white;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .dashboard-card .card-body {
            padding: 25px;
            text-align: center;
        }
        
        .dashboard-card .card-title {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.3em;
            margin-bottom: 15px;
        }
        
        .dashboard-card .card-text {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        
        .btn-dashboard {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-dashboard:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .employee-badge {
            background: var(--accent-color);
            color: white;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: 500;
        }
        
        .user-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .status-online {
            color: #2ecc71;
            font-weight: bold;
        }
        
        .quick-stats {
            background: var(--light-bg);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .stat-item {
            text-align: center;
            padding: 15px;
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: var(--primary-color);
            display: block;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9em;
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                margin: 10px;
                padding: 20px;
            }
            
            .welcome-section {
                padding: 20px;
            }
            
            .dashboard-card .card-body {
                padding: 20px;
            }
            
            .quick-stats {
                padding: 15px;
            }
        }
        
        /* Custom animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .dashboard-card {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .dashboard-card:nth-child(1) { animation-delay: 0.1s; }
        .dashboard-card:nth-child(2) { animation-delay: 0.2s; }
        .dashboard-card:nth-child(3) { animation-delay: 0.3s; }
        
        /* Priority indicators */
        .priority-high {
            color: #e74c3c;
            font-weight: bold;
        }
        
        .priority-medium {
            color: #f39c12;
            font-weight: bold;
        }
        
        .priority-low {
            color: #27ae60;
            font-weight: bold;
        }
        
        .task-list {
            list-style: none;
            padding: 0;
        }
        
        .task-list li {
            padding: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: between;
            align-items: center;
        }
        
        .task-list li:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <?php include '/../../layout/navbar.php'; ?>
    
    <div class="container">
        <div class="dashboard-container">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2>👨‍💼 Welcome, <?php echo htmlspecialchars($_SESSION['user']['full_name']); ?></h2>
                        <p class="mb-0">Employee Dashboard - Manage your repair tasks efficiently</p>
                        <div class="user-info">
                            <small>
                                <strong>Employee ID:</strong> <?php echo htmlspecialchars($_SESSION['user']['username']); ?> 
                                <span class="employee-badge">EMPLOYEE</span>
                                <span class="status-online">● Active</span>
                            </small>
                        </div>
                    </div>
                    <div class="col-md-4 text-right">
                        <div class="session-info">
                            <small>Session: <?php echo substr($_SESSION['user']['session_token'], 0, 16); ?>...</small>
                            <br>
                            <small id="current-time"></small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="quick-stats">
                <div class="row text-center">
                    <div class="col-md-3 stat-item">
                        <span class="stat-number">5</span>
                        <span class="stat-label">Pending Repairs</span>
                    </div>
                    <div class="col-md-3 stat-item">
                        <span class="stat-number">12</span>
                        <span class="stat-label">Completed Today</span>
                    </div>
                    <div class="col-md-3 stat-item">
                        <span class="stat-number">3</span>
                        <span class="stat-label">Urgent Tasks</span>
                    </div>
                    <div class="col-md-3 stat-item">
                        <span class="stat-number">94%</span>
                        <span class="stat-label">Success Rate</span>
                    </div>
                </div>
            </div>
            
            <!-- Main Dashboard Cards -->
            <div class="row">
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: var(--primary-color);">🛠️</span>
                            </div>
                            <h5 class="card-title">Repair Management</h5>
                            <p class="card-text">Manage repair orders, track progress, and update service status for assigned tasks.</p>
                            <a href="service_report.php" class="btn-dashboard">Service Reports</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: var(--accent-color);">👥</span>
                            </div>
                            <h5 class="card-title">Customer Management</h5>
                            <p class="card-text">Access customer information, service history, and communication records.</p>
                            <a href="customer_info.php" class="btn-dashboard">Manage Customers</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: var(--warning-color);">📦</span>
                            </div>
                            <h5 class="card-title">Parts Inventory</h5>
                            <p class="card-text">Check available parts, request components, and manage inventory usage.</p>
                            <a href="parts.php" class="btn-dashboard">View Inventory</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Additional Employee Features -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: #9b59b6;">📋</span>
                            </div>
                            <h5 class="card-title">Work Orders</h5>
                            <p class="card-text">View and manage your assigned work orders with priority levels and deadlines.</p>
                            <a href="work_service.php" class="btn-dashboard">My Work Orders</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: #e74c3c;">📊</span>
                            </div>
                            <h5 class="card-title">Performance</h5>
                            <p class="card-text">Track your repair statistics, completion rates, and performance metrics.</p>
                            <a href="employee_performance.php" class="btn-dashboard">View Performance</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Task List -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <h5 class="card-title" style="text-align: left;">📝 Today's Priority Tasks</h5>
                            <ul class="task-list">
                                <li>
                                    <span>Fix washing machine - Johnson residence</span>
                                    <span class="priority-high">HIGH PRIORITY</span>
                                </li>
                                <li>
                                    <span>AC maintenance - Smith apartment</span>
                                    <span class="priority-medium">MEDIUM PRIORITY</span>
                                </li>
                                <li>
                                    <span>Refrigerator diagnostic - Garcia house</span>
                                    <span class="priority-low">LOW PRIORITY</span>
                                </li>
                                <li>
                                    <span>TV repair - Brown office</span>
                                    <span class="priority-high">HIGH PRIORITY</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add interactive features
        document.addEventListener('DOMContentLoaded', function() {
            // Add click animation to cards
            const cards = document.querySelectorAll('.dashboard-card');
            cards.forEach(card => {
                card.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });
            
            // Update current time
            function updateTime() {
                const now = new Date();
                document.getElementById('current-time').textContent = now.toLocaleString();
            }
            
            setInterval(updateTime, 1000);
            updateTime();
            
            // Simulate live stats update
            function updateStats() {
                const stats = document.querySelectorAll('.stat-number');
                stats.forEach(stat => {
                    const current = parseInt(stat.textContent);
                    if (current < 20) { // Only update small numbers for demo
                        const newValue = current + Math.floor(Math.random() * 3) - 1;
                        if (newValue > 0 && newValue < 20) {
                            stat.textContent = newValue;
                        }
                    }
                });
            }
            
            setInterval(updateStats, 5000);
        });
    </script>
</body>
</html>