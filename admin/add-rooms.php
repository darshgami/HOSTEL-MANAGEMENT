<?php
    session_start();
    include('../includes/dbconn.php');
    include('../includes/check-login.php');
    check_login();

    if(isset($_POST['submit'])){
        $seater=$_POST['seater'];
        $roomno=$_POST['rmno'];
        $fees=$_POST['fee'];
        $type=$_POST['type'];
        $features=$_POST['features'];
        
        // Image Upload Logic
        $image = $_FILES['room_img']['name'];
        $image_tmp = $_FILES['room_img']['tmp_name'];
        $target = "../uploads/rooms/" . basename($image);

        // Check if room exists
        $sql="SELECT room_no FROM rooms where room_no=?";
        $stmt1 = $mysqli->prepare($sql);
        $stmt1->bind_param('i',$roomno);
        $stmt1->execute();
        $stmt1->store_result(); 
        $row_cnt=$stmt1->num_rows;
        if($row_cnt>0){
            echo"<script>alert('Room already exist!');</script>";
        } else {
            $query="INSERT into rooms (seater,room_no,fees,room_type,features,image) values(?,?,?,?,?,?)";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param('iiisss',$seater,$roomno,$fees,$type,$features,$image);
            $stmt->execute();
            
            if (move_uploaded_file($image_tmp, $target)) {
                echo"<script>alert('Room has been added successfully'); window.location='manage-rooms.php';</script>";
            } else {
                echo"<script>alert('Room added, but image upload failed');</script>";
            }
        }
    }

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
    <!-- Custom CSS -->
    <link href="../dist/css/style.min.css" rel="stylesheet">
    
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
                    <h4 class="page-title text-truncate text-white font-weight-medium mb-1">Add Elite Rooms</h4>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card glass-card">
                                <div class="card-body">
                                    <h4 class="card-title text-white">Basic Information</h4>
                                    <div class="form-group">
                                        <label class="text-white-50 small">ROOM NUMBER</label>
                                        <input type="text" name="rmno" placeholder="e.g. 101" id="rmno" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-white-50 small">SEATER / CAPACITY</label>
                                        <select class="form-control custom-select" id="seater" name="seater" required>
                                            <option value="">Select Capacity...</option>
                                            <option value="1">1 Person</option>
                                            <option value="2">2 Persons</option>
                                            <option value="3">3 Persons</option>
                                            <option value="4">4 Persons (AC Standard)</option>
                                            <option value="5">5 Persons (Non-AC Standard)</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-white-50 small">MONTHLY FEE (₹)</label>
                                        <input type="number" name="fee" id="fee" placeholder="e.g. 6000" required class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card glass-card">
                                <div class="card-body">
                                    <h4 class="card-title text-white">Room Type & Assets</h4>
                                    <div class="form-group">
                                        <label class="text-white-50 small">ROOM CATEGORY</label>
                                        <select class="form-control custom-select" name="type" required>
                                            <option value="AC">AC Room</option>
                                            <option value="Non-AC">Non-AC Room</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-white-50 small">FEATURES (Optional)</label>
                                        <textarea name="features" class="form-control" placeholder="e.g. WiFi, Attached Washroom, Study Table" rows="2"></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-white-50 small">ROOM IMAGE</label>
                                        <input type="file" name="room_img" class="form-control-file border border-secondary p-1 text-white-50" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4 pb-5">
                        <button type="submit" name="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow">
                            <i class="fas fa-plus-circle mr-2"></i>CREATE ROOM
                        </button>
                    </div>
                </form>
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

</body>

</html>