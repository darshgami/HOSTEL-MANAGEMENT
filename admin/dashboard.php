<?php
    session_start();
    include('../includes/dbconn.php');
    include('../includes/check-login.php');
    check_login();

?>

<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
    <title>Hostel Management System</title>
    <!-- Custom CSS -->
    <link href="../assets/extra-libs/c3/c3.min.css" rel="stylesheet">
    <link href="../assets/libs/chartist/dist/chartist.min.css" rel="stylesheet">
    <link href="../assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-theme="dark" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar" data-navbarbg="skin5">
             <?php include 'includes/navigation.php'?>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar" data-sidebarbg="skin5">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar" data-sidebarbg="skin5">
                <?php include 'includes/sidebar.php'?>
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-7 align-self-center">
                       <?php include 'includes/greetings-a.php'?>
                        <div class="d-flex align-items-center">
                            <!-- <nav aria-label="breadcrumb">
                                
                            </nav> -->
                        </div>
                    </div>
                    
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <h3 class="page-title text-white mb-4 elite-logo">📊 System Overview & Analytics</h3>
                
                <div class="row">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card glass-card border-0 shadow-lg">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h2 class="text-white mb-1 font-weight-medium"><?php include 'counters/student-count.php'?></h2>
                                        <h6 class="text-white-50 font-weight-normal mb-0 w-100 text-truncate">Total Students</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <div class="icon-shape bg-primary-transparent rounded-circle p-3">
                                            <i class="fas fa-user-graduate text-primary fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card glass-card border-0 shadow-lg">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h2 class="text-white mb-1 font-weight-medium"><?php include 'counters/room-count.php'?></h2>
                                        <h6 class="text-white-50 font-weight-normal mb-0 w-100 text-truncate">Hostel Rooms</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <div class="icon-shape bg-info-transparent rounded-circle p-3">
                                            <i class="fas fa-door-open text-info fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card glass-card border-0 shadow-lg border-left border-info">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <?php
                                        $stmt_p = $mysqli->query("SELECT count(*) FROM registration WHERE status='Pending'");
                                        $pending_count = $stmt_p->fetch_row()[0];
                                        ?>
                                        <h2 class="text-white mb-1 font-weight-medium"><?php echo $pending_count; ?></h2>
                                        <h6 class="text-white-50 font-weight-normal mb-0 w-100 text-truncate">Pending Requests</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <div class="icon-shape bg-info-transparent rounded-circle p-3">
                                            <i class="fas fa-clock text-info fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                                <a href="manage-bookings.php" class="stretched-link"></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="card glass-card border-0 shadow-lg border-left border-warning">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h2 class="text-warning mb-1 font-weight-medium">₹<?php include 'counters/pending-fees-count.php'?></h2>
                                        <h6 class="text-white-50 font-weight-normal mb-0 w-100 text-truncate">Pending Dues</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <div class="icon-shape bg-warning-transparent rounded-circle p-3">
                                            <i class="fas fa-file-invoice-dollar text-warning fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- *************************************************************** -->
                <!-- End First Cards -->
                <!-- *************************************************************** -->


                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card glass-card border-0 shadow-lg">
                            <div class="card-body">
                                <h4 class="card-title text-white mb-4"><i class="fas fa-chart-bar mr-2 text-primary"></i>Fee Payment Analytics</h4>
                                <canvas id="feeStatusChart" height="150"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card glass-card border-0 shadow-lg">
                            <div class="card-body">
                                <h4 class="card-title text-white mb-4"><i class="fas fa-images mr-2 text-info"></i>Hostel Showcase</h4>
                                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php
                                        $gret = "SELECT * FROM hostel_gallery LIMIT 5";
                                        $gstmt = $mysqli->query($gret);
                                        $active = "active";
                                        if($gstmt->num_rows > 0) {
                                            while($grow = $gstmt->fetch_assoc()) {
                                                echo '<div class="carousel-item '.$active.'">
                                                        <img src="../uploads/hostel/'.$grow['image_path'].'" class="d-block w-100 rounded shadow" alt="'.$grow['title'].'" style="height:200px; object-fit:cover;">
                                                    </div>';
                                                $active = "";
                                            }
                                        } else {
                                            echo '<div class="carousel-item active">
                                                    <img src="../assets/images/big/img1.jpg" class="d-block w-100 rounded" alt="Default" style="height:200px; object-fit:cover;">
                                                </div>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card glass-card border-0 shadow-lg">
                            <div class="card-body">
                                <h4 class="card-title text-white mb-4"><i class="fas fa-chart-pie mr-2 text-success"></i>Room Occupancy</h4>
                                <canvas id="roomOccupancyChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card glass-card border-0 shadow-lg">
                            <div class="card-body">
                                <h4 class="card-title text-white mb-4"><i class="fas fa-history mr-2 text-warning"></i>Recent System Activity</h4>
                                <div class="table-responsive">
                                    <table id="zero_config" class="table table-dark table-hover no-wrap border-secondary">
                                        <thead>
                                            <tr class="bg-primary text-white">
                                                <th class="border-0">#</th>
                                                <th class="border-0">Admin/User Email</th>
                                                <th class="border-0">Activity Log</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-white-50">
                                        <?php	
                                            $ret="SELECT * from userlog ORDER BY loginTime DESC LIMIT 5";
                                            $stmt= $mysqli->prepare($ret) ;
                                            $stmt->execute() ;
                                            $res=$stmt->get_result();
                                            $cnt=1;
                                            while($row=$res->fetch_object()) {
                                                    ?>
                                            <tr><td><?php echo $cnt;;?></td>
                                            <td><?php echo $row->userEmail;?></td>
                                            <td><?php echo date('d-M h:ia', strtotime($row->loginTime));?></td>
                                                </tr>
                                                <?php
                                            $cnt=$cnt+1;
                                                } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                
               
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <?php include '../includes/footer.php' ?>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- apps -->
    <!-- apps -->
    <script src="../dist/js/app-style-switcher.js"></script>
    <script src="../dist/js/feather.min.js"></script>
    <script src="../assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="../dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="../dist/js/custom.min.js"></script>
    <!--This page JavaScript -->
    <script src="../assets/extra-libs/c3/d3.min.js"></script>
    <script src="../assets/extra-libs/c3/c3.min.js"></script>
    <script src="../assets/libs/chartist/dist/chartist.min.js"></script>
    <script src="../assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>
    <script src="../dist/js/pages/dashboards/dashboard1.min.js"></script>
    <script src="../assets/extra-libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../dist/js/pages/datatable/datatable-basic.init.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Fee Status Chart
        const feeCtx = document.getElementById('feeStatusChart').getContext('2d');
        new Chart(feeCtx, {
            type: 'bar',
            data: {
                labels: ['Paid', 'Pending'],
                datasets: [{
                    label: 'Amount (₹)',
                    data: [
                        <?php 
                        $paid_res = $mysqli->query("SELECT SUM(amount) FROM fees WHERE status='Paid'");
                        $paid = $paid_res ? $paid_res->fetch_row()[0] : 0;
                        $pend_res = $mysqli->query("SELECT SUM(amount) FROM fees WHERE status='Pending'");
                        $pend = $pend_res ? $pend_res->fetch_row()[0] : 0;
                        echo ($paid?$paid:0) . "," . ($pend?$pend:0);
                        ?>
                    ],
                    backgroundColor: ['#28a745', '#ffc107']
                }]
            }
        });

        // Room Occupancy Chart
        const roomCtx = document.getElementById('roomOccupancyChart').getContext('2d');
        new Chart(roomCtx, {
            type: 'doughnut',
            data: {
                labels: ['Occupied', 'Available'],
                datasets: [{
                    data: [
                        <?php 
                        $occ_res = $mysqli->query("SELECT count(*) FROM registration");
                        $occ = $occ_res ? $occ_res->fetch_row()[0] : 0;
                        $tot_res = $mysqli->query("SELECT count(*) FROM rooms");
                        $tot = $tot_res ? $tot_res->fetch_row()[0] : 0;
                        echo $occ . "," . ($tot - $occ);
                        ?>
                    ],
                    backgroundColor: ['#17a2b8', '#e9ecef']
                }]
            }
        });
    </script>
</body>

</html>