<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Transactions</title>
    <link rel="shortcut Icon" href="../img/Repair.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/custom.css">    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
</head>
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
                <li class="active"><a href="transactions.php"><i class="material-icons">payment</i><span>Transactions</span></a></li>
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
                    <h4 class="page-title">Transactions</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Service</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Transactions</li>
                    </ol>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Transaction List</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Transaction ID</th>
                                                <th>Customer</th>
                                                <th>Appliance</th>
                                                <th>Parts Total</th>
                                                <th>Labor Total</th>
                                                <th>Total Amount</th>
                                                <th>Payment Status</th>
                                                <th>Payment Date</th>
                                                <th>Received By</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Sample Data Row 1 -->
                                            <tr>
                                                <td>2001</td>
                                                <td>Jun Antoni Reus Indino</td>
                                                <td>Samsung Washing Machine</td>
                                                <td>₱1,200.00</td>
                                                <td>₱800.00</td>
                                                <td>₱2,000.00</td>
                                                <td>Paid</td>
                                                <td>2024-07-01</td>
                                                <td>Ren Indino</td>
                                                <td>
                                                    <a href="#" class="update-payment" data-id="2001" data-toggle="modal" data-target="#updatePaymentModal">
                                                        <i class="material-icons" data-toggle="tooltip" title="Update Payment">payment</i>
                                                    </a>
                                                    <a href="#" class="view-transaction" data-id="2001">
                                                        <i class="material-icons" data-toggle="tooltip" title="View">visibility</i>
                                                    </a>
                                                    <a href="#" class="print-transaction" data-id="2001">
                                                        <i class="material-icons" data-toggle="tooltip" title="Print">print</i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <!-- Sample Data Row 2 -->
                                            <tr>
                                                <td>2002</td>
                                                <td>Louise Juliet Henson</td>
                                                <td>LG Refrigerator</td>
                                                <td>₱2,500.00</td>
                                                <td>₱1,000.00</td>
                                                <td>₱3,500.00</td>
                                                <td>Pending</td>
                                                <td>-</td>
                                                <td>Era Dumangcas</td>
                                                <td>
                                                    <a href="#" class="update-payment" data-id="2002" data-toggle="modal" data-target="#updatePaymentModal">
                                                        <i class="material-icons" data-toggle="tooltip" title="Update Payment">payment</i>
                                                    </a>
                                                    <a href="#" class="view-transaction" data-id="2002">
                                                        <i class="material-icons" data-toggle="tooltip" title="View">visibility</i>
                                                    </a>
                                                    <a href="#" class="print-transaction" data-id="2002">
                                                        <i class="material-icons" data-toggle="tooltip" title="Print">print</i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <!-- Sample Data Row 3 -->
                                            <tr>
                                                <td>2003</td>
                                                <td>Ren ren Indino</td>
                                                <td>Panasonic Air Conditioner</td>
                                                <td>₱1,800.00</td>
                                                <td>₱900.00</td>
                                                <td>₱2,700.00</td>
                                                <td>Paid</td>
                                                <td>2024-07-02</td>
                                                <td>Ren Indino</td>
                                                <td>
                                                    <a href="#" class="update-payment" data-id="2003" data-toggle="modal" data-target="#updatePaymentModal">
                                                        <i class="material-icons" data-toggle="tooltip" title="Update Payment">payment</i>
                                                    </a>
                                                    <a href="#" class="view-transaction" data-id="2003">
                                                        <i class="material-icons" data-toggle="tooltip" title="View">visibility</i>
                                                    </a>
                                                    <a href="#" class="print-transaction" data-id="2003">
                                                        <i class="material-icons" data-toggle="tooltip" title="Print">print</i>
                                                    </a>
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

            <!-- Update Payment Modal -->
            <div class="modal fade" id="updatePaymentModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form>
                            <div class="modal-header">
                                <h4 class="modal-title">Update Payment Status</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="transaction_id" id="update_transaction_id">
                                <div class="form-group">
                                    <label>Payment Status</label>
                                    <select name="payment_status" class="form-control" required>
                                        <option value="Paid">Paid</option>
                                        <option value="Pending">Pending</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Received By</label>
                                    <select name="received_by" class="form-control" required>
                                        <option value="">Select Staff</option>
                                        <option value="1">Era Dumangcas</option>
                                        <option value="2">Ren Indino</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update</button>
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
        $(document).ready(function(){
            // Toggle sidebar
            $(".xp-menubar").on('click',function(){
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });
            
            $(".xp-menubar,.body-overlay").on('click',function(){
                $('#sidebar,.body-overlay').toggleClass('show-nav');
            });

            // Set transaction ID for payment update
            $('.update-payment').click(function(){
                $('#update_transaction_id').val($(this).data('id'));
            });

            // Show 'No Transaction Found' if table is empty
            var tbody = $(".table tbody");
            if (tbody.children('tr').length === 0) {
                tbody.append('<tr><td colspan="10" class="text-center">No Transaction Found</td></tr>');
            }
        });
    </script>
</body>
</html>