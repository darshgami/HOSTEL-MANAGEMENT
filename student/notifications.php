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
    <title>Elite Notifications - Student</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .noti-card {
            background: rgba(30, 15, 60, 0.5) !important;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            transition: 0.3s;
        }
        .noti-card:hover { border-color: #6a11cb; transform: scale(1.01); }
        .noti-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: #fff;
        }
        .noti-msg { color: rgba(255, 255, 255, 0.85); line-height: 1.6; }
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
                    <h3 class="page-title text-white mb-1 elite-logo font-weight-bold">🔔 ELITE NOTIFICATIONS</h3>
                    <p class="text-white-50">Official broadcasts and announcements from the residence administration.</p>
                </div>

                <div class="row">
                    <div class="col-12">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM notifications ORDER BY created_at DESC");
                        $rows = $stmt->fetchAll();
                        if(count($rows) > 0) {
                            foreach($rows as $row) {
                        ?>
                        <div class="card noti-card mb-4 shadow-lg border-left border-primary" style="border-left-width: 5px !important;">
                            <div class="card-body p-4 text-left">
                                <div class="d-flex w-100 justify-content-between align-items-start mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="noti-icon mr-3 shadow"><i class="fas fa-bullhorn fa-lg"></i></div>
                                        <div>
                                            <h5 class="text-white font-weight-bold mb-0">Official Announcement</h5>
                                            <small class="text-primary font-weight-bold small uppercase"><?php echo date('d M, Y', strtotime($row['created_at'])); ?> • <?php echo date('h:i A', strtotime($row['created_at'])); ?></small>
                                        </div>
                                    </div>
                                    <span class="badge badge-primary px-3 py-1 text-white small rounded-pill">DIRECT NOTIFICATION</span>
                                </div>
                                <div class="noti-msg p-3 rounded" style="background: rgba(255,255,255,0.02); min-height: 80px; border: 1px solid rgba(255,255,255,0.05);">
                                    <?php echo $row['message']; ?>
                                </div>
                            </div>
                        </div>
                        <?php }
                        } else {
                        ?>
                        <div class="text-center py-5">
                            <i class="far fa-bell-slash fa-5x text-muted opacity-20 mb-4 d-block"></i>
                            <h3 class="text-white">No Communications Found</h3>
                            <p class="text-white-50">You're all caught up! Admin broadcasts will appear here when posted.</p>
                            <a href="dashboard.php" class="btn btn-outline-light rounded-pill px-4 mt-3">BACK TO COMMAND CENTER</a>
                        </div>
                        <?php } ?>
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
