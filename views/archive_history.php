<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Archive History</title>
    <link rel="shortcut Icon" href="../img/Repair.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/custom.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
    <style>
        .archive-table th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            white-space: nowrap;
        }

        .archive-table td {
            vertical-align: middle;
            white-space: nowrap;
        }

        .archive-table .id-column {
            width: 120px;
        }

        .archive-table .type-column {
            width: 100px;
        }

        .archive-table .description-column {
            min-width: 300px;
            white-space: normal;
        }

        .archive-table .date-column {
            width: 100px;
        }

        .archive-table .user-column {
            width: 100px;
        }

        .archive-table .actions-column {
            width: 100px;
            text-align: center;
        }

        .description-content {
            line-height: 1.2;
        }

        .description-content .main-text {
            font-weight: 500;
            margin-bottom: 2px;
        }

        .description-content .sub-text {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .archive-badge {
            font-size: 0.75rem;
            padding: 3px 8px;
        }

        .action-btns .btn {
            padding: 4px 8px;
            font-size: 0.8rem;
            margin-right: 5px;
        }

        .table-responsive {
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }

        .filter-bar {
            background: #f8f9fa;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .stats-card {
            background: #fff;
            border-radius: 4px;
            padding: 8px;
            text-align: center;
        }

        .stats-number {
            font-size: 1.8rem;
            font-weight: 600;
            color: #242424ff;
        }

        .pagination .page-link {
            color: #242424ff;
            border-color: #dee2e6;
        }

        .pagination .page-item.active .page-link {
            background-color: #242424ff;
            border-color: #242424ff;
            color: #fff;
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="body-overlay"></div>

        <!-- Sidebar -->
        <?php include __DIR__ . '/../layout/sidebar.php'; ?>

        <div id="content">
            <!-- Top Navbar -->
            <?php
            $pageTitle = 'Archive History';
            $breadcrumb = 'Archive';
            include __DIR__ . '/../layout/navbar.php';
            ?>

            <!-- Main Content -->
            <div class="main-content">
                <div class="row mb-4 mt-2">



                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Archived Records</h5>
                    </div>

                    <!-- Filter for Archived Records -->
                    <div class="filter-bar">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-3">
                                <label class="form-label mb-0"><strong>Type:</strong></label>
                                <select class="form-control form-control-sm">
                                    <option>All Records</option>
                                    <option>Transactions</option>
                                    <option>Customers</option>
                                    <option>Services</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label mb-0"><strong>Date Range:</strong></label>
                                <select class="form-control form-control-sm">
                                    <option>All Time</option>
                                    <option>Last 7 Days</option>
                                    <option>Last 30 Days</option>
                                    <option>Last 90 Days</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover archive-table mb-0">
                                <thead>
                                    <tr>
                                        <th class="id-column">ID</th>
                                        <th class="type-column">Type</th>
                                        <th class="description-column">Description</th>
                                        <th class="date-column">Archived Date</th>
                                        <th class="user-column">Archived By</th>
                                        <th class="actions-column">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Example Row -->
                                    <tr>
                                        <td class="id-column"><strong>TRX-2024-001</strong></td>
                                        <td class="type-column"><span class="badge badge-primary archive-badge">Transaction</span></td>
                                        <td class="description-column">
                                            <div class="description-content">
                                                <div class="main-text">Jun Antoni Reus Indino</div>
                                                <div class="sub-text">Samsung Washing Machine - ₱2,000.00</div>
                                            </div>
                                        </td>
                                        <td class="date-column">2024-07-15</td>
                                        <td class="user-column">admin</td>
                                        <td class="actions-column">
                                            <button class="btn btn-success btn-sm restore-btn" title="Restore">
                                                <i class="material-icons" style="font-size: 14px;">restore</i>
                                            </button>

                                            <button class="btn btn-danger btn-sm delete-btn" title="Delete Permanently">
                                                <i class="material-icons" style="font-size: 14px;">delete</i>
                                            </button>
                                        </td>
                                    </tr>
                                    <!-- More rows... -->
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-between align-items-center p-3 border-top">
                                <div class="text-muted">
                                    Showing <span class="font-weight-bold">1</span> to <span class="font-weight-bold">10</span> of <span class="font-weight-bold">24</span> entries
                                </div>
                                <nav aria-label="Archive navigation">
                                    <ul class="pagination pagination-sm mb-0">
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                                        </li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                    <!-- Restore Confirmation Modal -->
                    <div class="modal fade" id="restoreConfirmModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title">Confirm Restore</h5>
                                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to restore this?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">No</button>
                                    <button type="button" class="btn btn-success btn-sm" id="confirmRestoreBtn">Yes</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Confirmation Modal -->
                    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">Confirm Delete</h5>
                                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete this?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">No</button>
                                    <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">Yes</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Scripts -->
                    <script src="../js/jquery-3.3.1.min.js"></script>
                    <script src="../js/popper.min.js"></script>
                    <script src="../js/bootstrap.min.js"></script>

                    <script type="text/javascript">
                        $(document).ready(function() {
                            let rowToDelete, rowToRestore;

                            // Sidebar toggle
                            $(".xp-menubar").on('click', function() {
                                $('#sidebar').toggleClass('active');
                                $('#content').toggleClass('active');
                            });

                            $(".xp-menubar,.body-overlay").on('click', function() {
                                $('#sidebar,.body-overlay').toggleClass('show-nav');
                            });

                            // Select all checkbox
                            $('thead .form-check-input').change(function() {
                                const isChecked = $(this).prop('checked');
                                $('tbody .form-check-input').prop('checked', isChecked);
                            });

                            // Restore action with modal
                            $('.restore-btn').click(function() {
                                rowToRestore = $(this).closest('tr');
                                $('#restoreConfirmModal').modal('show');
                            });

                            $('#confirmRestoreBtn').click(function() {
                                const recordId = rowToRestore.find('td:nth-child(2)').text();
                                rowToRestore.fadeOut(300, function() {
                                    $(this).remove();
                                    showAlert('success', `${recordId} has been restored successfully.`);
                                });
                                $('#restoreConfirmModal').modal('hide');
                            });

                            // Delete action with modal
                            $('.delete-btn').click(function() {
                                rowToDelete = $(this).closest('tr');
                                $('#deleteConfirmModal').modal('show');
                            });

                            $('#confirmDeleteBtn').click(function() {
                                const recordId = rowToDelete.find('td:nth-child(2)').text();
                                rowToDelete.fadeOut(300, function() {
                                    $(this).remove();
                                    showAlert('warning', `${recordId} has been permanently deleted.`);
                                });
                                $('#deleteConfirmModal').modal('hide');
                            });

                            // Alert notification
                            function showAlert(type, message) {
                                const alertHtml = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert" 
                         style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                        ${message}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                `;
                                $('body').append(alertHtml);

                                setTimeout(() => {
                                    $('.alert').alert('close');
                                }, 5000);
                            }
                        });
                    </script>
</body>

</html>