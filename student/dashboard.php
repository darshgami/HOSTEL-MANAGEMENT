<?php
session_start();
include('../includes/pdocon.php');
include('../includes/check-login.php');
check_login();
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elite Dashboard - Student</title>
    <link href="../assets/libs/chartist/dist/chartist.min.css" rel="stylesheet">
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .stat-card {
            background: linear-gradient(135deg, rgba(106, 17, 203, 0.2), rgba(37, 117, 252, 0.2));
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 30px;
            text-align: center;
            transition: all 0.4s ease;
        }
        .stat-icon { font-size: 2.5rem; margin-bottom: 20px; opacity: 0.7; }
        .glass-card {
            background: rgba(30, 15, 60, 0.5) !important;
            backdrop-filter: blur(20px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .quick-action-btn {
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 700;
            letter-spacing: 1px;
            box-shadow: 0 10px 20px rgba(106, 17, 203, 0.4);
            transition: 0.3s;
        }
    </style>
</head>
<body>
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    
    <div id="main-wrapper" data-theme="dark" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <header class="topbar" data-navbarbg="skin5">
             <?php include '../includes/student-navigation.php'?>
        </header>
        <aside class="left-sidebar" data-sidebarbg="skin5">
            <div class="scroll-sidebar" data-sidebarbg="skin5">
                <?php include '../includes/student-sidebar.php'?>
            </div>
        </aside>
        
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="mb-5">
                    <?php include '../includes/greetings.php'?>
                    <p class="text-white-50">Welcome to your central residency command center. Managed by Elite Residency Systems.</p>
                </div>

                <?php 
                    $uemail = $_SESSION['login'];
                    // Total available beds across all rooms
                    $stmt_total = $pdo->query("SELECT SUM(available_beds) as total FROM rooms");
                    $total_avail = ($stmt_total) ? $stmt_total->fetch()['total'] : 0;
                    
                    $stmt_ac = $pdo->query("SELECT SUM(available_beds) as total FROM rooms WHERE room_type='AC'");
                    $ac_avail = ($stmt_ac) ? $stmt_ac->fetch()['total'] : 0;
                    
                    $stmt_nonac = $pdo->query("SELECT SUM(available_beds) as total FROM rooms WHERE room_type='Non-AC'");
                    $non_ac_avail = ($stmt_nonac) ? $stmt_nonac->fetch()['total'] : 0;
                    
                    // My Current Booking Status
                    $stmt_my = $pdo->prepare("SELECT roomno, status FROM registration WHERE emailid = ? ORDER BY id DESC LIMIT 1");
                    $stmt_my->execute([$uemail]);
                    $my_reg = $stmt_my->fetch();
                ?>
                
                <div class="row mb-5">
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <i class="fas fa-bed stat-icon text-primary"></i>
                            <h5 class="text-white-50 small text-uppercase mb-2">Beds Available</h5>
                            <h1 class="text-white font-weight-bold"><?php echo $total_avail ?? 0; ?></h1>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <i class="fas fa-snowflake stat-icon text-info"></i>
                            <h5 class="text-white-50 small text-uppercase mb-2">AC Vacancies</h5>
                            <h1 class="text-white font-weight-bold"><?php echo $ac_avail ?? 0; ?></h1>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <i class="fas fa-fan stat-icon text-warning"></i>
                            <h5 class="text-white-50 small text-uppercase mb-2">Standard Vacancies</h5>
                            <h1 class="text-white font-weight-bold"><?php echo $non_ac_avail ?? 0; ?></h1>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card border-<?php echo ($my_reg && $my_reg['status'] == 'Confirmed') ? 'success' : (($my_reg && $my_reg['status'] == 'Pending') ? 'warning' : 'danger'); ?>">
                            <i class="fas <?php echo ($my_reg && $my_reg['status'] == 'Confirmed') ? 'fa-check-circle text-success' : (($my_reg && $my_reg['status'] == 'Pending') ? 'fa-hourglass-half text-warning' : 'fa-times-circle text-danger'); ?> stat-icon"></i>
                            <h5 class="text-white-50 small text-uppercase mb-2">My Booking Info</h5>
                            <h6 class="text-white font-weight-bold">
                                <?php echo ($my_reg) ? "Suite $my_reg[roomno]: $my_reg[status]" : "No Active Reservation"; ?>
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Announcements -->
                    <div class="col-lg-8 mb-4">
                        <div class="card glass-card h-100 shadow-lg">
                            <div class="card-body">
                                <h4 class="text-white mb-4 d-flex align-items-center">
                                    <i class="fas fa-bullhorn mr-3 text-primary"></i> Administrative Broadcasts
                                </h4>
                                <div class="noti-list">
                                    <?php
                                    $notifs = $pdo->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 5")->fetchAll();
                                    if(count($notifs) > 0){
                                        foreach($notifs as $n){
                                    ?>
                                    <div class="noti-item border-bottom border-light opacity-80 py-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge badge-primary px-3 py-1">Notice</span>
                                            <small class="text-white-50"><?php echo date('M d, Y', strtotime($n['created_at'])); ?></small>
                                        </div>
                                        <p class="text-white font-weight-light mb-0"><?php echo $n['message']; ?></p>
                                    </div>
                                    <?php
                                        }
                                    } else {
                                        echo "<div class='text-center py-5'><i class='fas fa-inbox fa-3x text-muted opacity-20 d-block mb-3'></i><p class='text-white-50'>No new announcements found.</p></div>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="col-lg-4 mb-4">
                        <div class="card glass-card h-100 shadow-lg p-3">
                            <div class="card-body text-center d-flex flex-column justify-content-center">
                                <i class="fas fa-bolt text-primary fa-4x mb-4 opacity-50"></i>
                                <h3 class="text-white font-weight-bold mb-3">Elite Operations</h3>
                                <p class="text-white-50 mb-5">Manage your residencies, verify payment status, or resolve support tickets.</p>
                                
                                <a href="book-hostel.php" class="btn quick-action-btn text-white mb-3">
                                    APPLY FOR SUITE <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                                <a href="complaints.php" class="btn btn-outline-light btn-block rounded-pill py-3">
                                    <i class="fas fa-headset mr-2"></i>Support Center
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include '../includes/footer.php' ?>
        </div>
    </div>
    
    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../dist/js/app-style-switcher.js"></script>
    <script src="../dist/js/feather.min.js"></script>
    <script src="../dist/js/sidebarmenu.js"></script>
    <script src="../dist/js/custom.min.js"></script>
</body>
</html>