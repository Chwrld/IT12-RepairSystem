<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Parts - Repair Service</title>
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
                <li class="active"><a href="parts.php"><i class="material-icons">build</i><span>Parts</span></a></li>
                <li><a href="transactions.php"><i class="material-icons">payment</i><span>Transactions</span></a></li>
                <li><a href="staff.php"><i class="material-icons">engineering</i><span>Staff</span></a></li>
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
                    <h4 class="page-title">Parts</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Service</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Parts</li>
                    </ol>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Manage Parts</h5>
                                <button type="button" class="btn btn-success d-flex align-items-center" data-toggle="modal" data-target="#addPartModal">
                                    <i class="material-icons mr-2">&#xE147;</i> Add New Part
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Part Number</th>
                                                <th>Description</th>
                                                <th>Price</th>
                                                <th>QTY</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="partsTableBody">
                                            <!-- Add more static rows as needed -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Part Modal -->
            <div class="modal fade" id="addPartModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="post" id="addPartsForm">
                            <div class="modal-header">
                                <h4 class="modal-title">Add New Part</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Part Number</label>
                                    <input type="text" name="parts_no" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control" rows="3" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Price</label>
                                    <input type="number" name="price" class="form-control" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label>Quantity</label>
                                    <input type="number" name="quantity_stock" class="form-control" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">Add</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Part Modal -->
            <div class="modal fade" id="editPartModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="post" id="editPartsForm">
                            <div class="modal-header">
                                <h4 class="modal-title">Edit Part</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="part_id" id="edit_part_id">
                                <div class="form-group">
                                    <label>Part Number</label>
                                    <input type="text" name="parts_no" id="edit_part_no" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" id="edit_description" class="form-control" rows="3" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Price</label>
                                    <input type="number" name="price" id="edit_price" class="form-control" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label>Quantity</label>
                                    <input type="number" name="quantity_stock" id="edit_qty" class="form-control" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Delete Part Modal -->
            <div class="modal fade" id="deletePartModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="post" id="deletePartsForm">
                            <div class="modal-header">
                                <h4 class="modal-title">Delete Part</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="part_id" id="delete_part_id">
                                <p>Are you sure you want to delete this part?</p>
                                <p class="text-warning"><small>This action cannot be undone.</small></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Delete</button>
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
        let currentPartContext = {
            id: null,
            name: null
        };

        const API_BASE_URL = '../../RepairSystem/backend/api/parts_api.php';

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
            loadParts();

            $(".xp-menubar").on('click',function(){
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });
            
            $(".xp-menubar,.body-overlay").on('click',function(){
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });


            function loadParts() {
                console.log("Attempting to load parts from:", API_BASE_URL);

                $.ajax({
                   url: API_BASE_URL + '?action=getAllParts',
                   type: 'GET',
                   dataType: 'json',
                   success: function(response) {
                    console.log("Full API Response:", response);

                    let parts = [];
                    let message = 'No parts found';

                    if(response && response.success) {
                        if(response.data && response.data.success && Array.isArray(response.data.data)) {
                            parts = response.data.data;
                            message = response.data.message || 'Parts loaded successfully';
                        }

                        else if(Array.isArray(response.data)) {
                            parts = response.data;
                            message = response.message || 'Parts loaded successfully';
                        } else {
                            console.warn("Unexpected response format:", response);
                            message = 'Unexpected data format received';
                        }

                        if(parts.length === 0) {
                            console.warn(message);
                        }
                        renderParts(parts);

                    } else {
                        const errorMsg = response?.message || (response.data && response.data.message) || 'Unknown error';

                        console.error("API Error:", errorMsg);
                        $('#partsTableBody').html(
                            '<tr><td colspan="5">Error: ' + errorMsg + '</td></tr>'
                        );

                    }
                   },
                   error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    $('#partsTableBody').html(
                        '<tr><td colspan="5">Failed to load data. Check console.</td></tr>'
                    );
                   } 
                });
            }

             function renderParts(parts) {
                console.log("Rendering parts:", parts);

                const $tableBody = $('#partsTableBody');
                $tableBody.empty();

                if(!Array.isArray(parts)) {
                    console.error("Invalid parts data - expected array:", parts);
                    $tableBody.html('<tr><td colspan="5">Error: Invalid data format</td></tr>');
                    return;
                }

                if(parts.length === 0) {
                    $tableBody.html('<tr><td colspan="6" class="text-center">No parts found</td></tr>');
                    return;
                }

                try {
                    const html = parts.map(part => {
                        return `<tr>
                                    <td>${part.PartID || ''}</td>
                                    <td>${part.Part_No || ''}</td>
                                    <td>${part.Description || ''}</td>
                                    <td>${part.Price || ''}</td>
                                    <td>${part.Quantity_Stock || ''}</td>
                                    <td>
                                        <span class='d-inline-flex'>
                                            <a href='#' class='edit-part mr-2' data-id='${part.PartID}' data-toggle='modal' data-target='#editPartModal' title='EditParts'>
                                                <i class="material-icons" data-toggle="tooltip" title="Edit">&#xE254;</i>
                                            </a>
                                            <a href="#" class="delete-part mr-2" data-id="${part.PartID}" data-toggle="modal" data-target="#deletePartModal" title='DeleteParts'>
                                                <i class="material-icons" data-toggle="tooltip" title="Delete">&#xE872;</i>
                                            </a>
                                        </span>
                                    </td>
                                </tr>`;
                    }).join('');

                        $('#partsTableBody').html(html);
                        bindPartsEvents();
                } catch (error) {
                    console.error("Error rendering parts:", error);
                    $tableBody.html('<tr><td colspan="5">Error displaying part data</td></tr>');
                }
            }

            function bindPartsEvents() {
                //edit parts
                $('.edit-part').click(function() {
                    const partId = $(this).data('id');

                    $.ajax({
                        url: API_BASE_URL + '?action=getPartsById&id=' + partId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            if(response && response.success) {
                                $('#edit_part_id').val(response.data.PartID);
                                $('#edit_part_no').val(response.data.Part_No);
                                $('#edit_description').val(response.data.Description);
                                $('#edit_price').val(response.data.Price);
                                $('#edit_qty').val(response.data.Quantity_Stock);
                            }
                        }
                    });
                });

                //delete part
                $('.delete-part').click(function() {
                    $('#delete_part_id').val($(this).data('id'));
                    $('#deletePartModal').modal('show');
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

            //add parts submit get and data
            $('#addPartsForm').submit(function(e) {
                e.preventDefault();

                const partsData = {
                    parts_no: $('input[name="parts_no"]').val(),
                    description: $('textarea[name="description"]').val(),
                    price: $('input[name="price"]').val(),
                    quantity_stock: $('input[name="quantity_stock"]').val()
                };

                $.ajax({
                    url: API_BASE_URL + '?action=addPart',
                    type: 'POST',
                    data: JSON.stringify(partsData),
                    contentType: 'application/json',
                    success: function(response) {
                        if(response && response.success) {
                            $('#addPartModal').modal('hide');
                            $('#addPartsForm')[0].reset();
                            loadParts();
                            showAlert('success', 'Parts added successfully');
                        } else {
                            alert('Error adding parts: ' + (response?.message || 'Unknown error'));
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            });

            //edit part 
            $('#editPartsForm').submit(function(e) {
                e.preventDefault();

                const formData = $(this).serializeArray().reduce((obj, item) => {
                    obj[item.name] = item.value;
                    return obj;
                }, {});

                $.ajax({
                    url: API_BASE_URL + '?action=updatePart',
                    type: 'POST',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function(response) {
                        if(response && response.success) {
                            $('#editPartModal').modal('hide');
                            $('#editPartsForm')[0].reset();
                            loadParts();
                            showAlert('success', 'Part updated successfully');
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            });

            //delete part
            $('#deletePartsForm').submit(function(e) {
                e.preventDefault();
                const partId = $('#delete_part_id').val();

                $.ajax({
                    url: API_BASE_URL + '?action=deletePart&id=' + partId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success) {
                            $('#deletePartModal').modal('hide');
                            $('#deletePartsForm')[0].reset();
                            loadParts();
                            showAlert('success', 'Part deleted successfully');
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseText);
                    }
                });
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function(){

            $(".xp-menubar").on('click',function(){
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });
            
            $(".xp-menubar,.body-overlay").on('click',function(){
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });

            // Set data for edit part modal (example lang poo)
            $('.edit-part').click(function(){
                const partId = $(this).data('id');
                $('#edit_part_id').val(partId);
                // Example static data for demonstration
                if(partId == 1) {
                    $('#edit_part_no').val('PN-001');
                    $('#edit_description').val('Compressor');
                    $('#edit_price').val('1500.00');
                    $('#edit_qty').val('5');
                } else if(partId == 2) {
                    $('#edit_part_no').val('PN-002');
                    $('#edit_description').val('Thermostat');
                    $('#edit_price').val('350.00');
                    $('#edit_qty').val('10');
                }
            });

            // Set data for delete part modal
            $('.delete-part').click(function(){
                $('#delete_part_id').val($(this).data('id'));
            });
        });
    </script>
</body>
</html>