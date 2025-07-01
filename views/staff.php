<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Staff Management</title>
    <link rel="shortcut Icon" href="../img/Repair.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/custom.css">    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
</head>

<style>
    .actions-col {
            min-width: 180px; /* Adjust as needed */
        }
        .actions-col a {
            display: inline-block;
            margin-right: 8px;
            vertical-align: middle;
        }
        .actions-col a:last-child {
            margin-right: 0;
        }

        .alert-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            animation: slideIn 0.5s forwards;
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
</style>

<body>
    <div class="wrapper">
        <div class="body-overlay"></div>

        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3><img src="../img/Repair.png" class="img-fluid"/><span>Repair Service</span></h3>
            </div>
            <ul class="list-unstyled components">
                <li><a href="home.php"><i class="material-icons">dashboard</i><span>Dashboard</span></a></li>
                <li><a href="customer_info.php"><i class="material-icons">people</i><span>Customer Info</span></a></li>
                <li><a href="service_report.php"><i class="material-icons">description</i><span>Service report</span></a></li>
                <li><a href="parts.php"><i class="material-icons">build</i><span>Parts</span></a></li>
                <li><a href="transactions.php"><i class="material-icons">payment</i><span>Transactions</span></a></li>
                <li class="active"><a href="staff.php"><i class="material-icons">engineering</i><span>Staff</span></a></li>
            </ul>
        </nav>

        <div id="content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <div class="xp-topbar">
                    <div class="row">
                        <div class="col-2 col-md-1 col-lg-1 order-2 order-md-1 align-self-center">
                            <div class="xp-menubar">
                                <span class="material-icons text-white">signal_cellular_alt</span>
                            </div>
                        </div>
                        <div class="col-md-5 col-lg-3 order-3 order-md-2">
                            <div class="xp-searchbar">
                                <form>
                                    <div class="input-group">
                                        <input type="search" class="form-control" placeholder="Search">
                                        <div class="input-group-append">
                                            <button class="btn" type="submit" id="button-addon2">GO</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="xp-breadcrumbbar text-center">
                    <h4 class="page-title">Staff Management</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Service</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Staff</li>
                    </ol>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Manage Staff</h5>
                                <button type="button" class="btn btn-success d-flex align-items-center" data-toggle="modal" data-target="#addStaffModal">
                                    <span class="material-icons mr-2">person_add</span> Add New Staff
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Full Name</th>
                                                <th>Username</th>
                                                <th>Email</th>
                                                <th>Password</th>
                                                <th>Role</th>
                                                <th>Status</th>
                                                <th>Date Created</th>
                                                <th>Last Login</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="staffsTableBody">
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Staff Modal -->
            <div class="modal fade" id="addStaffModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        
                        <form method="post" id="addStaffForm">
                            <div class="modal-header">
                                <h4 class="modal-title">Add Staff Member</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="fullname" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Role</label>
                                    <select name="role" class="form-control" required>
                                        <option value="">Select Role</option>
                                        <option value="Technician">Technician</option>
                                        <option value="Cashier">Cashier</option>
                                        <option value="Manager">Manager</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control" required>
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" name="add_staff" class="btn btn-success">Add</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Staff Modal -->
            <div class="modal fade" id="editStaffModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        
                        <form method="post" id="editStaffForm">
                            <div class="modal-header">
                                <h4 class="modal-title">Edit Staff Member</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="staff_id" id="edit_staff_id">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="fullname" id="edit_full_name" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" id="edit_username" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" id="edit_email" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Role</label>
                                    <select name="role" id="edit_role" class="form-control" required>
                                        <option value="">Select Role</option>
                                        <option value="Technician">Technician</option>
                                        <option value="Cashier">Cashier</option>
                                        <option value="Manager">Manager</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" id="edit_status" class="form-control" required>
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" name="edit_staff" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Delete Staff Modal -->
            <div class="modal fade" id="deleteStaffModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        
                        <form method="post" id="deleteStaffForm">
                            <div class="modal-header">
                                <h4 class="modal-title">Delete Staff Member</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="staff_id" id="delete_staff_id">
                                <p>Are you sure you want to delete this staff member?</p>
                                <p class="text-warning"><small>This action cannot be undone.</small></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" name="delete_staff" class="btn btn-danger">Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="footer-in">
                        <p class="mb-0">2025 Repair Service - Ranes, Angelo C., Palen, Andrew E., Omega, Angel Andrea B.</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>

    <script type="text/javascript">
        const API_BASE_URL = '../../RepairSystem/backend/api/staff_api.php';

        function showAlert(type, message) {
            $('.alert-notification').remove();

            const alertHtml = `
                <div class="alert-notification alert alert-${type} alert-dismissible fade show">
                    ${message}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            `;

            $('body').prepend(alertHtml);

            setTimeout(() => {
                $('.alert-notification').alert('close');
            }, 5000);
        }

        $(document).ready(function() {
            loadStaffs();

            $(".xp-menubar").on('click',function(){
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });
            
            $(".xp-menubar,.body-overlay").on('click',function(){
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });


            function loadStaffs() {
                console.log("Attempting to load staffs from:", API_BASE_URL);

                $.ajax({
                    url: API_BASE_URL + '?action=getAllStaffs',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        console.log("Full API Response:", response);

                        let staffs = [];
                        let message = 'No staffs found';

                        if(response && response.success) {
                            if(response.data && response.data.success && Array.isArray(response.data.data)) {
                                staffs = response.data.data;
                                message = response.data.message || 'Staffs loaded successfully';
                            }

                            else if(Array.isArray(response.data)) {
                                staffs = response.data;
                                message = response.message || 'Staffs loaded successfully';
                            } else {
                                console.warn("Unexpected response format:", response);
                                message = 'Unexpected data format received';
                            }

                            if(staffs.length === 0) {
                                console.warn(message);
                            }
                            renderStaffs(staffs);
                        } else {
                            const errorMsg = response?.message || (response.data && response.data.message) || 'Unkown error';
                        
                            console.error("API Error:", errorMsg);
                            $('#staffsTableBody').html(
                                '<tr><td colspan="10">Error: ' + errorMsg + '</td></tr>'
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        console.erroor("AJAX Error:", status, error);
                        $('#staffsTableBody').html(
                            '<tr><td colspan="10">Failed to load data. Check console.</td></tr>'
                        );
                    }
                });
            }

            function renderStaffs(staffs) {
                console.log("Rendering staffs:", staffs);

                const $tableBody = $('#staffsTableBody');
                $tableBody.empty();

                if(!Array.isArray(staffs)) {
                    console.error("Invalid staff data - expected array:", staffs);
                    $tableBody.html('<tr><td colspan="10">Error: Invalid data format</td></tr>');
                    return;
                }

                if(staffs.length === 0) {
                    $tableBody.html('<tr><td colspan="10" class="text-center">No staffs found</td></tr>');
                    return;
                }

                try {
                    const html = staffs.map(staff => {
                        return `
                            <tr>
                                <td>${staff.StaffID || ''}</td>
                                <td>${staff.Fullname || ''}</td>
                                <td>${staff.Username || ''}</td>
                                <td>${staff.Email || ''}</td>
                                <td>${staff.Password ? staff.Password : '[hashed]'}</td>
                                <td>${staff.Role || ''}</td>
                                <td>${staff.Status || ''}</td>
                                <td>
                                    <span>
                                        <a href="#" class="edit-staff" data-id="${staff.StaffID}" data-toggle="modal" data-target="#editStaffModal">
                                            <i class="material-icons" data-toggle="tooltip" title="Edit">&#xE254;</i>
                                        </a>
                                        <a href="#" class="delete-staff" data-id="${staff.StaffID}" data-toggle="modal" data-target="#deleteStaffModal">
                                            <i class="material-icons" data-toggle="tooltip" title="Delete">&#xE872;</i>
                                        </a>
                                    </span>
                                </td>
                            </tr>
                        `;
                    }).join('');

                    $('#staffsTableBody').html(html);
                    bindStaffsEvents();
                } catch (error) {
                    console.error("Error rendering staffs:", error);
                    $tableBody.html('<tr><td colspan="10">Error displaying staff data</td></tr>');
                }
            }

            function bindStaffsEvents() {
                //edit staffs
                $('.edit-staff').click(function() {
                    const staffId = $(this).data('id');

                    $.ajax({
                        url: API_BASE_URL + '?action=getStaffsById&id=' + staffId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            if(response && response.success) {
                                $('#edit_staff_id').val(response.data.StaffID);
                                $('#edit_full_name').val(response.data.Fullname);
                                $('#edit_username').val(response.data.Username);
                                $('#edit_email').val(response.data.Email);
                                $('#edit_role').val(response.data.Role);
                                $('#edit_status').val(response.data.Status);
                            }
                        }
                    });
                });

                //delete staff
                $('.delete-staff').click(function() {
                    $('#delete_staff_id').val($(this).data('id'));
                    $('#deleteStaffModal').modal('show');
                });
            }

            $.fn.serializeObject = function() {
                const arr = $(this).serializeArray();
                const obj = {};
                for(let item of arr) {
                    obj[item.name] = item.value;
                }
                return obj;
            }

            //add staff
            $('#addStaffForm').submit(function(e) {
                e.preventDefault();

                const formData = $(this).serializeArray().reduce((obj, item) => {
                    obj[item.name] = item.value;
                    return obj;
                }, {});

                $.ajax({
                    url: API_BASE_URL + '?action=addStaff',
                    type: 'POST',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function(response) {
                        if(response && response.success) {
                            $('#addStaffModal').modal('hide');
                            $('#addStaffForm')[0].reset();
                            loadStaffs();
                            showAlert('success', 'Staffs added successfully');
                        } else {
                            alert('Error adding parts: ' + (response?.message) || 'Unknown error');
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            });

            //edit staff
            $('#editStaffForm').submit(function(e) {
                e.preventDefault();

                const formData = $(this).serializeArray().reduce((obj, item) => {
                    obj[item.name] = item.value;
                    return obj;
                }, {});

                $.ajax({
                    url: API_BASE_URL + '?action=updateStaff',
                    type: 'POST', 
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function(response) {
                        if(response && response.success) {
                            $('#editStaffModal').modal('hide');
                            $('#editStaffForm')[0].reset();
                            loadStaffs();
                            showAlert('success', 'Staff updated successfully');
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            });

            //delete staff
            $('#deleteStaffForm').submit(function(e) {
                e.preventDefault();
                const staffId = $('#delete_staff_id').val();

                $.ajax({
                    url: API_BASE_URL + '?action=deleteStaff&id=' + staffId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success) {
                            $('#deleteStaffModal').modal('hide');
                            $('#deleteStaffForm')[0].reset();
                            loadStaffs();
                            showAlert('success', 'Staff deleted successfully');
                        } else {
                            alert('Error: '+ response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            });
        });

    </script>

    
</body>
</html> 