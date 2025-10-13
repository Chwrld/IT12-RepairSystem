<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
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
            margin-left: 250px;
            width: calc(100% - 250px);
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Card Styles */
        .card {
            background: var(--card-bg);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text);
            margin: 0;
        }
        
        /* Button Styles */
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .btn-success {
            background: var(--success);
            color: white;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        
        .table th {
            background: #f8f9fa;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: var(--text);
            border-bottom: 2px solid #dee2e6;
        }
        
        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .table tr:hover {
            background-color: #f8f9fa;
        }
        
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0,0,0,.02);
        }
        
        /* view button */
        .btn-view {
            color: #fff;
            padding: 3px 6px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
            font-size: 0.30rem;
            border-radius: 6px;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            border-radius: 14px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
        }
        
        .close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6c757d;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .modal-footer {
            padding: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Customer Details Styles */
        .customer-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-group {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: 600;
            color: var(--text-light);
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        
        .info-value {
            color: var(--text);
            font-size: 1rem;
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
        @media (max-width: 768px) {
            #content {
                margin-left: 0;
                width: 100%;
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
            
            .body-overlay.show-nav {
                display: block;
            }
            
            .customer-details {
                grid-template-columns: 1fr;
            }
            
            .menu-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
       

        <!-- Include Sidebar -->
        <?php include 'staff_sidebar.php'; ?>
        
        <div id="content">
          <!-- Navbar -->
            <?php
              $pageTitle = "Customer information";
              $pageCrumb = "Customer";
              include 'staffnavbar.php'; 
              ?>
            <div class="content-area">
                <!-- Customers Table Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Customer List</h5>
                        <button class="btn btn-success" id="addCustomerBtn">
                            <span class="material-icons">person_add</span> Add Customer
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Full Name</th>
                                        <th>Address</th>
                                        <th>Phone Number</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="customersTableBody">
                                    <!-- Customer data will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Details Modal -->
    <div class="modal" id="customerDetailsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Customer Details</h4>
                <button type="button" class="close" id="closeDetailsModal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="customer-details">
                    <div>
                        <div class="info-group">
                            <div class="info-label">Customer ID</div>
                            <div class="info-value" id="detailId"></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Full Name</div>
                            <div class="info-value" id="detailName"></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Phone Number</div>
                            <div class="info-value" id="detailPhone"></div>
                        </div>
                    </div>
                    <div>
                        <div class="info-group">
                            <div class="info-label">Address</div>
                            <div class="info-value" id="detailAddress"></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Email</div>
                            <div class="info-value" id="detailEmail"></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Customer Since</div>
                            <div class="info-value" id="detailSince"></div>
                        </div>
                    </div>
                    <div>
                        <div class="info-group">
                            <div class="info-label">Appliances</div>
                            <div class="info-value" id="detailAppliances"></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Last Service</div>
                            <div class="info-value" id="detailLastService"></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Status</div>
                            <div class="info-value" id="detailStatus"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="closeDetailsBtn">Close</button>
            </div>
        </div>
    </div>

    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            // Sidebar Toggle - Same as your parts page
            $(".xp-menubar").on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });

            $(".xp-menubar,.body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });

            // Close sidebar when clicking on overlay
            $(".body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').removeClass('show-nav');
            });

            // Initialize customer data
            initializeCustomerData();
            
            // Search functionality
            $('#searchInput').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                filterCustomers(searchTerm);
            });
        });

        // Sample customer data
        let customers = [
            {
                id: 1,
                first_name: "James",
                last_name: "Omosay",
                address: "Secret St., Davao City",
                phone_no: "09072339518",
                email: "jamesomosay@gmail.com",
                since: "2025-10-02",
                appliances: "Refrigerator, Washing Machine",
                last_service: "2025-09-25",
                status: "Active"
            },
            {
                id: 2,
                first_name: "Era",
                last_name: "Dumangcas",
                address: "Secret St., Davao City",
                phone_no: "097565746",
                email: "dumangcas@gmail.com",
                since: "2025-10-02",
                appliances: "Air Conditioner",
                last_service: "2025-09-24",
                status: "Active"
            },
            {
                id: 3,
                first_name: "Ren",
                last_name: "Indino",
                address: "Secret St., Davao City",
                phone_no: "09723264465",
                email: "indino@gmail.com",
                since: "2025-10-02",
                appliances: "Television, Microwave",
                last_service: "2025-09-23",
                status: "Active"
            }
        ];

        // DOM Elements
        const customersTableBody = document.getElementById('customersTableBody');
        const customerDetailsModal = document.getElementById('customerDetailsModal');
        const closeDetailsModal = document.getElementById('closeDetailsModal');
        const closeDetailsBtn = document.getElementById('closeDetailsBtn');
        const addCustomerBtn = document.getElementById('addCustomerBtn');

        // Initialize the page
        function initializeCustomerData() {
            renderCustomersTable(customers);
            
            // Event listeners for modal
            closeDetailsModal.addEventListener('click', () => hideModal(customerDetailsModal));
            closeDetailsBtn.addEventListener('click', () => hideModal(customerDetailsModal));
            
            // Add customer button
            addCustomerBtn.addEventListener('click', function() {
                alert('Add Customer functionality would go here');
            });
        }

        // Filter customers based on search term
        function filterCustomers(searchTerm) {
            if (!searchTerm) {
                renderCustomersTable(customers);
                return;
            }
            
            const filteredCustomers = customers.filter(customer => {
                const fullName = `${customer.first_name} ${customer.last_name}`.toLowerCase();
                const address = customer.address.toLowerCase();
                const phone = customer.phone_no.toLowerCase();
                const email = customer.email.toLowerCase();
                
                return fullName.includes(searchTerm) || 
                       address.includes(searchTerm) || 
                       phone.includes(searchTerm) ||
                       email.includes(searchTerm) ||
                       customer.id.toString().includes(searchTerm);
            });
            
            renderCustomersTable(filteredCustomers);
        }

        // Render customers table
        function renderCustomersTable(customersToRender) {
            customersTableBody.innerHTML = '';
            
            if (customersToRender.length === 0) {
                customersTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">
                            No customers found.
                        </td>
                    </tr>
                `;
                return;
            }
            
            customersToRender.forEach(customer => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${customer.id}</td>
                    <td>${customer.first_name} ${customer.last_name}</td>
                    <td>${customer.address}</td>
                    <td>${customer.phone_no}</td>
                    <td>
                        <a href="#" class="btn-view" onclick="viewCustomerDetails(${customer.id})">
                            <span class="material-icons">visibility</span> 
                        </a>
                    </td>
                `;
                customersTableBody.appendChild(row);
            });
        }

        // Show modal
        function showModal(modal) {
            modal.classList.add('active');
        }

        // Hide modal
        function hideModal(modal) {
            modal.classList.remove('active');
        }
        
        function viewCustomerDetails(id) {
            const customer = customers.find(c => c.id === id);
            if (!customer) return;
            
            document.getElementById('detailId').textContent = customer.id;
            document.getElementById('detailName').textContent = `${customer.first_name} ${customer.last_name}`;
            document.getElementById('detailPhone').textContent = customer.phone_no;
            document.getElementById('detailAddress').textContent = customer.address;
            document.getElementById('detailEmail').textContent = customer.email;
            document.getElementById('detailSince').textContent = formatDate(customer.since);
            document.getElementById('detailAppliances').textContent = customer.appliances;
            document.getElementById('detailLastService').textContent = formatDate(customer.last_service);
            document.getElementById('detailStatus').textContent = customer.status;
            
            showModal(customerDetailsModal);
        }

        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateString).toLocaleDateString(undefined, options);
        }
    </script>
</body>
</html>