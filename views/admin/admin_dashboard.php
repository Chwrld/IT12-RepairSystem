<?php
require_once __DIR__ . '/../../bootstrap.php';
session_start();
// error_log("=== ADMIN DASHBOARD DEBUG ===");
// error_log("Session data: " . print_r($_SESSION, true));

require __DIR__ . '/../../backend/handlers/authHandler.php';

$auth = new AuthHandler();
// error_log("Before requireAuth call");
$userSession = $auth->requireAuth('admin');
// error_log("After requireAuth call - User session: " . print_r($userSession, true));
// error_log("Session token in session: " . ($_SESSION['user']['session_token'] ?? 'NOT SET'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-bg: #f8f9fa;
            --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --hover-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: var(--light-bg);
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
            background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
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
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .stats-badge {
            background: var(--secondary-color);
            color: white;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 0.8em;
            margin-left: 5px;
        }
        
        .user-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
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
        
        /* Status indicators */
        .status-online {
            color: var(--success-color);
            font-weight: bold;
        }
        
        .admin-badge {
            background: var(--warning-color);
            color: white;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: 500;
        }
    </style>
</head>
<body>
    
    <div class="container">
             <?php include __DIR__ . '/../../layout/sidebar.php'; ?>
        <div class="dashboard-container">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2>👋 Welcome back, <?php echo htmlspecialchars($_SESSION['user']['full_name'] ?? $_SESSION['user']['username']); ?></h2>
                        <p class="mb-0">Administrator Dashboard - Manage your repair system efficiently</p>
                        <div class="user-info">
                            <small>
                                <strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['user']['username']); ?> 
                                <span class="admin-badge">ADMIN</span>
                                <span class="status-online">● Online</span>
                            </small>
                        </div>
                    </div>
                    <div class="col-md-4 text-right">
                        <div class="session-info">
                            <small>Session: <?php echo substr($_SESSION['user']['session_token'], 0, 16); ?>...</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Dashboard Cards -->
            <div class="row">
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: var(--secondary-color);">👥</span>
                            </div>
                            <h5 class="card-title">User Management</h5>
                            <p class="card-text">Manage staff accounts, permissions, and access controls across the system.</p>
                            <a href="user_management.php" class="btn-dashboard">Manage Users</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: var(--success-color);">📊</span>
                            </div>
                            <h5 class="card-title">System Reports</h5>
                            <p class="card-text">View comprehensive analytics, performance reports, and business insights.</p>
                            <a href="reports.php" class="btn-dashboard">View Reports</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: var(--warning-color);">🔐</span>
                            </div>
                            <h5 class="card-title">Active Sessions</h5>
                            <p class="card-text">Monitor and manage active user sessions for security and performance.</p>
                            <a href="sessions.php" class="btn-dashboard">View Sessions</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Additional Cards Row -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: var(--danger-color);">🛠️</span>
                            </div>
                            <h5 class="card-title">Service Management</h5>
                            <p class="card-text">Oversee all repair services, assignments, and service completion rates.</p>
                            <a href="service_report.php" class="btn-dashboard">Manage Services</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: #9b59b6;">📦</span>
                            </div>
                            <h5 class="card-title">Inventory Control</h5>
                            <p class="card-text">Manage parts inventory, stock levels, and supply chain operations.</p>
                            <a href="parts.php" class="btn-dashboard">View Inventory</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="card-body">
                            <div class="card-icon mb-3">
                                <span style="font-size: 3em; color: #1abc9c;">💰</span>
                            </div>
                            <h5 class="card-title">Financial Overview</h5>
                            <p class="card-text">Track revenue, expenses, and financial performance metrics.</p>
                            <a href="transactions.php" class="btn-dashboard">View Finance</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactive features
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
        });
    </script>
</body>
</html>