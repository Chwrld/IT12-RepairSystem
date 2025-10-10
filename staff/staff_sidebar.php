<?php
// staff_sidebar.php

// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);

// Define active states for each page
$dashboard_active = ($current_page == 'staff_dashboard.php') ? 'active' : '';
$customers_active = ($current_page == 'customers_info.php') ? 'active' : '';
$service_report_active = ($current_page == 'service_report.php') ? 'active' : '';
$parts_active = ($current_page == 'parts_management.php') ? 'active' : '';
?>
<!-- Sidebar Navigation -->
<nav id="sidebar">
    <div class="sidebar-header">
        <h3>
            <img src="../img/Repair.png" class="img-fluid" alt="Repair Service Logo"/>
            <span>Repair Service</span>
        </h3>
    </div>
    <ul class="list-unstyled components">
        <li class="<?php echo $dashboard_active; ?>">
            <a href="staff_dashboard.php">
                <span class="material-icons">dashboard</span>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="<?php echo $customers_active; ?>">
            <a href="customers_info.php">
                <span class="material-icons">people</span>
                <span>Customer Info</span>
            </a>
        </li>
        <li class="<?php echo $service_report_active; ?>">
            <a href="service_report.php">
                <span class="material-icons">description</span>
                <span>Service Report</span>
            </a>
        </li>
        <li class="<?php echo $parts_active; ?>">
            <a href="#">
                <span class="material-icons">build</span>
                <span>Parts Management</span>
            </a>
        </li>
        <li>
            <a href="../authentication/logout.php" class="logout-sidebar">
                <span class="material-icons">logout</span>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</nav>

<style>
#sidebar {
    background: #fff;
    min-height: 100vh;
    width: 250px;
    position: fixed;
    top: 0;
    left: 0;
    box-shadow: 2px 0 6px rgba(0,0,0,0.2);
    z-index: 1000;
    transition: all 0.3s ease;
}

.sidebar-header {
    background: #fff;
    padding: 20px;
    text-align: center;
    border-bottom: 1px solid #e2e8f0;
}

.sidebar-header h3 {
    color: #000;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    font-size: 1.2rem;
    margin: 0;
}

.sidebar-header img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
}

#sidebar .components {
    padding: 0;
    margin: 0;
}

#sidebar .components li {
    list-style: none;
}

#sidebar .components li a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    color: #222222;
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

#sidebar .components li a:hover {
    background: #353535;
    color: #fff;
    border-left: 4px solid #00c851;
}

#sidebar .components li a:hover .material-icons {
    color: #fff;
}

#sidebar .components li.active a {
    background: #495057;
    color: #fff;
    border-left: 4px solid #00c851;
}

#sidebar .components li.active a .material-icons {
    color: #fff; 
}

.logout-sidebar {
    margin-top: 20px;
    background: #dc3545 !important;
    color: white !important;
}

.logout-sidebar:hover {
    background: #c82333 !important;
}

/* Responsive sidebar */
@media (max-width: 768px) {
    #sidebar {
        width: 200px;
        transform: translateX(-100%);
    }
    
    #sidebar.active {
        transform: translateX(0);
    }
}
</style>