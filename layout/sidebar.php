<nav id="sidebar">
    <div class="sidebar-header">
        <h3>
            <img src="../img/Repair.png" class="img-fluid" />
            <span>Repair Service</span>
        </h3>
    </div>
    <ul class="list-unstyled components">
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : ''; ?>">
            <a href="home.php"><i class="material-icons">dashboard</i><span>Dashboard</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'customer_info.php' ? 'active' : ''; ?>">
            <a href="customer_info.php"><i class="material-icons">people</i><span>Customer Info</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'service_report.php' ? 'active' : ''; ?>">
            <a href="service_report.php"><i class="material-icons">description</i><span>Service Report</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'transactions.php' ? 'active' : ''; ?>">
            <a href="transactions.php"><i class="material-icons">payment</i><span>Transactions</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'parts.php' ? 'active' : ''; ?>">
            <a href="parts.php"><i class="material-icons">build</i><span>Parts</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'work_service.php' ? 'active' : ''; ?>">
            <a href="work_service.php"><i class="material-icons">miscellaneous_services</i><span>Work Service</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'staff.php' ? 'active' : ''; ?>">
            <a href="staff.php"><i class="material-icons">engineering</i><span>Staff</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'archive_history.php' ? 'active' : ''; ?>">
            <a href="archive_history.php"><i class="material-icons">archive</i><span>Archive History</span></a>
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
        box-shadow: 2px 0 6px rgba(0, 0, 0, 0.2);
    }

    .sidebar-header {
        background: #4d4d4dff;
        padding: 20px;
        text-align: center;
    }

    #sidebar .components li {
        list-style: none;
    }

    #sidebar .components li a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 20px;
        color: #222222ff;
        text-decoration: none;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    #sidebar .components li a:hover {
        background: #353535ff;
        color: #fff;
        border-left: 4px solid #00c851;
    }

    #sidebar .components li a:hover i {
        color: #fff;
    }

    #sidebar .components li.active a {
        background: #495057;
        color: #fff;
        border-left: 4px solid #00c851;
    }

    #sidebar .components li.active a i {
        color: #fff;
    }
</style>
<script src="../js/sidebar.js"></script>