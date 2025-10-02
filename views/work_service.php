<?php
require_once __DIR__ . '/../bootstrap.php';
session_start();
require __DIR__ . '/../backend/handlers/authHandler.php';
$auth = new AuthHandler();
$userSession = $auth->requireAuth('both');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charser="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Work Servivce</title>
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
        min-width: 180px;
        /* Adjust as needed */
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
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
</style>

<body>
    <div class="wrapper">
        <div class="body-overlay"></div>
        <!-- Sidebar -->
        <?php include __DIR__ . '/../layout/sidebar.php'; ?>

        <div id="content">
            <!-- Top Navbar -->
            <?php
            $pageTitle = 'Work Service';
            $breadcrumb = 'Work Service';
            include __DIR__ . '/../layout/navbar.php';
            ?>
            <!-- Main Content -->
            <div class="main-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Service Labor</h5>
                                <button type="button" class="btn btn-success d-flex align-items-center" data-toggle="modal" data-target="#addWorkServiceModal" id="addWorkServiceBtn">
                                    <i class="material-icons mr-2">&#xE147;</i> Add New Service
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Service Work</th>
                                                <th>Labor Price</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="workServiceTableBody">
                                            <tr>
                                                <td>1</td>
                                                <td>Diagnosis & Inspection</td>
                                                <td>600.00</td>
                                                <td class="actions-col">
                                                    <span class='d-inline-flex'>
                                                        <a href='#' class='edit-workservice mr-2' data-id='1' data-toggle='modal' data-target='#editWorkServiceModal' title='EditWorkService'>
                                                            <i class="material-icons" data-toggle="tooltip" title="Edit">&#xE254;</i>
                                                        </a>
                                                        <a href="#" class="delete-workservice mr-2" data-id="1" data-toggle="modal" data-target="#deleteWorkServiceModal" title='DeleteWorkService'>
                                                            <i class="material-icons" data-toggle="tooltip" title="Delete">&#xE872;</i>
                                                        </a>
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>General Cleaning</td>
                                                <td>800.00</td>
                                                <td class="actions-col">
                                                    <span class='d-inline-flex'>
                                                        <a href='#' class='edit-workservice mr-2' data-id='2' data-toggle='modal' data-target='#editWorkServiceModal' title='EditWorkService'>
                                                            <i class="material-icons" data-toggle="tooltip" title="Edit">&#xE254;</i>
                                                        </a>
                                                        <a href="#" class="delete-workservice mr-2" data-id="2" data-toggle="modal" data-target="#deleteWorkServiceModal" title='DeleteWorkService'>
                                                            <i class="material-icons" data-toggle="tooltip" title="Delete">&#xE872;</i>
                                                        </a>
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Work Service Modal -->
            <div class="modal fade" id="addWorkServiceModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="post" id="addWorkServiceForm">
                            <div class="modal-header">
                                <h4 class="modal-title">Add Service Work</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Service Work</label>
                                    <input type="text" name="service_work" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Labor Price</label>
                                    <input type="number" name="labor_price" class="form-control" step="0.01" required>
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

            <!-- Edit Work Service Modal -->
            <div class="modal fade" id="editWorkServiceModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="post" id="editWorkServiceForm">
                            <div class="modal-header">
                                <h4 class="modal-title">Edit Work Service</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="workservice_id" id="edit_workservice_id">
                                <div class="form-group">
                                    <label>Service Work</label>
                                    <input type="text" name="service_work" id="edit_service_work" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Labor Price</label>
                                    <input type="number" name="labor_price" id="edit_labor_price" class="form-control" step="0.01" required>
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

            <!-- Delete Work Service Modal -->
            <div class="modal fade" id="deleteWorkServiceModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="post" id="deleteWorkServiceForm">
                            <div class="modal-header">
                                <h4 class="modal-title">Delete Work Service</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="workservice_id" id="delete_workservice_id">
                                <p>Are you sure you want to delete this work service?</p>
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
            <?php include __DIR__ . '/../layout/footer.php'; ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            // Sidebar collapse/expand logic (copied from parts.php)
            $(".xp-menubar").on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });
            $(".xp-menubar,.body-overlay").on('click', function() {
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });

            // Show modal on button click (redundant, but ensures click works)
            $('#addWorkServiceBtn').on('click', function() {
                $('#addWorkServiceModal').modal('show');
            });

            // Edit work service sample
            $('.edit-workservice').on('click', function() {
                var id = $(this).data('id');
                $('#edit_workservice_id').val(id);
                $('#edit_service_work').val('');
                $('#edit_labor_price').val('');
            });

            // Delete work service sample
            $('.delete-workservice').on('click', function() {
                var id = $(this).data('id');
                $('#delete_workservice_id').val(id);
            });
        });
    </script>
</body>

</html>