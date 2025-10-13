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
        
        /* Pagination Styles */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding: 10px 0;
        }
        
        .pagination-info {
            font-size: 14px;
            color: var(--text-light);
        }
        
        .pagination {
            display: flex;
            list-style: none;
            gap: 5px;
        }
        
        .page-item {
            margin: 0;
        }
        
        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border: 1px solid var(--border);
            background-color: white;
            color: var(--text);
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .page-link:hover {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }
        
        .page-item.active .page-link {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #f8f9fa;
            border-color: #dee2e6;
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
            color: #ff0000ff;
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
            
            .pagination-container {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            .pagination {
                flex-wrap: wrap;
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
                        
                        <!-- Pagination -->
                        <div class="pagination-container">
                            <div class="pagination-info" id="paginationInfo">
                                Showing 0 to 0 of 0 entries
                            </div>
                            <ul class="pagination" id="pagination">
                                <!-- Pagination buttons will be populated here -->
                            </ul>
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
            },
            {
                id: 4,
                first_name: "Maria",
                last_name: "Santos",
                address: "123 Main St., Davao City",
                phone_no: "09123456789",
                email: "maria.santos@gmail.com",
                since: "2025-09-15",
                appliances: "Refrigerator",
                last_service: "2025-09-10",
                status: "Active"
            },
            {
                id: 5,
                first_name: "Juan",
                last_name: "Dela Cruz",
                address: "456 Oak St., Davao City",
                phone_no: "09234567890",
                email: "juan.delacruz@gmail.com",
                since: "2025-09-20",
                appliances: "Washing Machine, Air Conditioner",
                last_service: "2025-09-18",
                status: "Active"
            },
            {
                id: 6,
                first_name: "Ana",
                last_name: "Reyes",
                address: "789 Pine St., Davao City",
                phone_no: "09345678901",
                email: "ana.reyes@gmail.com",
                since: "2025-09-25",
                appliances: "Television",
                last_service: "2025-09-22",
                status: "Active"
            },
            {
                id: 7,
                first_name: "Pedro",
                last_name: "Gonzales",
                address: "321 Elm St., Davao City",
                phone_no: "09456789012",
                email: "pedro.gonzales@gmail.com",
                since: "2025-10-01",
                appliances: "Microwave, Refrigerator",
                last_service: "2025-09-28",
                status: "Active"
            },
            {
                id: 8,
                first_name: "Sofia",
                last_name: "Lopez",
                address: "654 Maple St., Davao City",
                phone_no: "09567890123",
                email: "sofia.lopez@gmail.com",
                since: "2025-10-05",
                appliances: "Air Conditioner",
                last_service: "2025-10-02",
                status: "Active"
            },
            {
                id: 9,
                first_name: "Miguel",
                last_name: "Torres",
                address: "987 Cedar St., Davao City",
                phone_no: "09678901234",
                email: "miguel.torres@gmail.com",
                since: "2025-10-08",
                appliances: "Washing Machine",
                last_service: "2025-10-05",
                status: "Active"
            },
            {
                id: 10,
                first_name: "Isabella",
                last_name: "Garcia",
                address: "147 Walnut St., Davao City",
                phone_no: "09789012345",
                email: "isabella.garcia@gmail.com",
                since: "2025-10-10",
                appliances: "Television, Microwave",
                last_service: "2025-10-07",
                status: "Active"
            },
            {
                id: 11,
                first_name: "Carlos",
                last_name: "Martinez",
                address: "258 Birch St., Davao City",
                phone_no: "09890123456",
                email: "carlos.martinez@gmail.com",
                since: "2025-10-12",
                appliances: "Refrigerator, Air Conditioner",
                last_service: "2025-10-09",
                status: "Active"
            },
            {
                id: 12,
                first_name: "Elena",
                last_name: "Rodriguez",
                address: "369 Spruce St., Davao City",
                phone_no: "09901234567",
                email: "elena.rodriguez@gmail.com",
                since: "2025-10-15",
                appliances: "Washing Machine",
                last_service: "2025-10-12",
                status: "Active"
            }
        ];

        // Pagination variables
        let currentPage = 1;
        const rowsPerPage = 10;
        let filteredCustomers = [...customers];

        // DOM Elements
        const customersTableBody = document.getElementById('customersTableBody');
        const customerDetailsModal = document.getElementById('customerDetailsModal');
        const closeDetailsModal = document.getElementById('closeDetailsModal');
        const closeDetailsBtn = document.getElementById('closeDetailsBtn');
        const addCustomerBtn = document.getElementById('addCustomerBtn');
        const paginationElement = document.getElementById('pagination');
        const paginationInfoElement = document.getElementById('paginationInfo');

        // Initialize the page
        function initializeCustomerData() {
            renderCustomersTable();
            setupPagination();
            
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
                filteredCustomers = [...customers];
            } else {
                filteredCustomers = customers.filter(customer => {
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
            }
            
            currentPage = 1;
            renderCustomersTable();
            setupPagination();
        }

        // Render customers table
        function renderCustomersTable() {
            customersTableBody.innerHTML = '';
            
            if (filteredCustomers.length === 0) {
                customersTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">
                            No customers found.
                        </td>
                    </tr>
                `;
                updatePaginationInfo(0, 0, 0);
                return;
            }
            
            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = Math.min(startIndex + rowsPerPage, filteredCustomers.length);
            const paginatedCustomers = filteredCustomers.slice(startIndex, endIndex);
            
            paginatedCustomers.forEach(customer => {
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
            
            updatePaginationInfo(startIndex + 1, endIndex, filteredCustomers.length);
        }

        // Setup pagination
        function setupPagination() {
            paginationElement.innerHTML = '';
            
            const pageCount = Math.ceil(filteredCustomers.length / rowsPerPage);
            
            if (pageCount <= 1) return;
            
            // Previous button
            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<a class="page-link" href="#" onclick="changePage(${currentPage - 1})">Previous</a>`;
            paginationElement.appendChild(prevLi);
            
            // Page numbers
            const maxVisiblePages = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(pageCount, startPage + maxVisiblePages - 1);
            
            if (endPage - startPage + 1 < maxVisiblePages) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }
            
            for (let i = startPage; i <= endPage; i++) {
                const pageLi = document.createElement('li');
                pageLi.className = `page-item ${i === currentPage ? 'active' : ''}`;
                pageLi.innerHTML = `<a class="page-link" href="#" onclick="changePage(${i})">${i}</a>`;
                paginationElement.appendChild(pageLi);
            }
            
            // Next button
            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === pageCount ? 'disabled' : ''}`;
            nextLi.innerHTML = `<a class="page-link" href="#" onclick="changePage(${currentPage + 1})">Next</a>`;
            paginationElement.appendChild(nextLi);
        }

        // Change page
        function changePage(page) {
            const pageCount = Math.ceil(filteredCustomers.length / rowsPerPage);
            
            if (page < 1 || page > pageCount) return;
            
            currentPage = page;
            renderCustomersTable();
            setupPagination();
        }

        // Update pagination info
        function updatePaginationInfo(start, end, total) {
            if (total === 0) {
                paginationInfoElement.textContent = 'Showing 0 to 0 of 0 entries';
            } else {
                paginationInfoElement.textContent = `Showing ${start} to ${end} of ${total} entries`;
            }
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