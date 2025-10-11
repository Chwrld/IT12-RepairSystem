<?php
// staff_sidebar.php

// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);

// Define active states for each page
$dashboard_active = ($current_page == 'staff_dashboard.php') ? 'active' : '';
$customers_active = ($current_page == 'customers_info.php') ? 'active' : '';
$service_report_active = ($current_page == 'services_report.php') ? 'active' : '';
$parts_active = ($current_page == 'parts_management.php') ? 'active' : '';
?>
<!-- Sidebar Navigation -->
<nav id="sidebar">
    <div class="sidebar-header">
         <h3>
            <img src="../img/Repair.png" class="img-fluid" />
            Repair Service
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
            <a href="services_report.php">
                <span class="material-icons">description</span>
                <span>Service Report</span>
            </a>
        </li>
        <li class="<?php echo $parts_active; ?>">
            <a href="parts_management.php">
                <span class="material-icons">build</span>
                <span>Parts Management</span>
            </a>
        </li>
    </ul>

    <!-- logout button -->
    <div class="logout-container">
        <a href="#" class="btn-logout" id="logoutBtn">
            <span class="material-icons align-middle">logout</span>
            <span class="logout-text">Logout</span>
        </a>
    </div>
</nav>

<!-- logout Confirmation -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
            </div>
            <div class="modal-body text-center">
                <div class="logout-icon mb-3">
                    <span class="material-icons" style="font-size: 48px; color: #dc3545;">logout</span>
                </div>
                <h6 class="mb-2">Are you sure you want to log out?</h6>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="../authentication/logout.php" class="btn btn-danger" id="confirmLogout">Logout</a>
            </div>
        </div>
    </div>
</div>

<style>
    #sidebar {
        background: #fff;
        min-height: 100vh;
        width: 250px;
        position: fixed;
        top: 0;
        left: 0;
        display: flex;
        flex-direction: column;
        box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        z-index: 1000;
    }

    .sidebar-header {
        background: #ffffff;
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        flex-shrink: 0;
    }

    .sidebar-header-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        text-align: center;
    }

    .sidebar-logo {
        width: 50px;
        height: 50px;
        object-fit: contain;
    }

    .sidebar-header h3 {
        color: #141414;
        margin: 0;
        font-size: 1.1rem;
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: 0.5px;
    }

    #sidebar .components {
        padding: 0;
        margin: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    #sidebar .components li {
        list-style: none;
    }

    #sidebar .components li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        color: #222222;
        text-decoration: none;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
        font-weight: 500;
    }

    #sidebar .components li a .material-icons {
        font-size: 20px;
        transition: color 0.3s ease;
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

    /* Logout Container */
    .logout-container {
        margin-top: auto;
        padding: 20px;
        border-top: 1px solid #e2e8f0;
        flex-shrink: 0;
    }

    .btn-logout {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background-color: #961623;
        color: #fff;
        border: none;
        padding: 12px 16px;
        border-radius: 8px;
        text-decoration: none;
        width: 100%;
        margin: 0 auto;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .btn-logout:hover {
        background-color: #dc3545;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    .logout-text {
        font-weight: 500;
    }

    .material-icons.align-middle {
        vertical-align: middle;
        font-size: 20px;
    }

    /* Logout Modal Styles */
    .logout-icon {
        width: 80px;
        height: 80px;
        background: #f8f9fa;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border: 2px solid #e9ecef;
    }

    .modal-header {
        border-bottom: 1px solid #dee2e6;
        background: #494949;
        padding: 15px 20px;
    }

    .modal-title {
        font-weight: 600;
        color: #ffffff;
        margin: 0;
    }

    .btn-close {
        filter: invert(1);
        opacity: 0.8;
    }

    .btn-close:hover {
        opacity: 1;
    }

    .modal-body {
        padding: 25px 20px;
    }

    .modal-body h6 {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .modal-footer {
        border-top: 1px solid #dee2e6;
        padding: 20px;
        gap: 12px;
    }

    .btn-secondary {
        background: #6c757d;
        border: none;
        padding: 10px 24px;
        border-radius: 6px;
        font-weight: 500;
        min-width: 100px;
        transition: all 0.3s ease;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        color: white;
    }

    .btn-danger {
        background: #dc3545;
        border: none;
        padding: 10px 24px;
        border-radius: 6px;
        font-weight: 500;
        min-width: 100px;
        transition: all 0.3s ease;
        color: white;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-danger:hover {
        background: #c82333;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        color: white;
    }

    /* Animation for modal */
    .modal.fade .modal-dialog {
        transform: translateY(-50px);
        transition: transform 0.3s ease-out;
    }

    .modal.show .modal-dialog {
        transform: translateY(0);
    }

    /* Ensure modal backdrop works properly */
    .modal-backdrop {
        z-index: 1040;
    }

    .modal {
        z-index: 1050;
    }

    @media (max-width: 768px) {
        #sidebar {
            width: 100%;
            position: relative;
            min-height: auto;
        }
        
        .sidebar-header {
            padding: 12px 15px;
        }
        
        .sidebar-header-content {
            flex-direction: row;
            justify-content: center;
            gap: 10px;
        }
        
        .sidebar-logo {
            width: 35px;
            height: 35px;
        }
        
        .sidebar-header h3 {
            font-size: 1rem;
        }
        
        .btn-logout {
            max-width: 180px;
            padding: 10px 14px;
        }
        
        .modal-dialog {
            margin: 20px;
        }
        
        .logout-icon {
            width: 70px;
            height: 70px;
        }
    }

    @media (max-width: 576px) {
        .modal-dialog {
            margin: 10px;
        }
        
        .logout-icon {
            width: 60px;
            height: 60px;
        }
        
        .modal-footer {
            padding: 15px;
            flex-direction: column;
        }
        
        .modal-footer .btn {
            width: 100%;
            margin: 0;
        }
        
        .btn-secondary, .btn-danger {
            padding: 10px 20px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the logout button and modal
        const logoutBtn = document.getElementById('logoutBtn');
        const logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));
        
        // Prevent default logout link behavior and show modal instead
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();
                logoutModal.show();
            });
        }
        
        // Optional: Add keyboard event for Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && document.getElementById('logoutModal').classList.contains('show')) {
                logoutModal.hide();
            }
        });
        
        // Optional: Add click outside modal to close
        document.getElementById('logoutModal').addEventListener('click', function(e) {
            if (e.target === this) {
                logoutModal.hide();
            }
        });

        // Handle confirm logout click
        const confirmLogout = document.getElementById('confirmLogout');
        if (confirmLogout) {
            confirmLogout.addEventListener('click', function(e) {
                // Optional: Add loading state or confirmation
                console.log('Logging out...');
                // The actual redirect will happen via the href attribute
            });
        }
    });
</script>

<!-- Include Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>