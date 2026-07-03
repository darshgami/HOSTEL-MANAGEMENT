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
    <title>My Residence Details - Elite Hostel</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .residence-card {
            background: rgba(30, 15, 60, 0.6);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .detail-row {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 0;
        }
        .detail-label {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .detail-value {
            color: #fff;
            font-weight: 600;
        }
        .room-hero-img {
            height: 350px;
            width: 100%;
            object-fit: cover;
            border-radius: 20px;
        }
        .bg-primary-transparent {
            background: rgba(106, 17, 203, 0.1) !important;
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
                <h3 class="page-title text-white mb-4 elite-logo">🏠 MY CURRENT RESIDENCE</h3>

                <?php	
                $uemail = $_SESSION['login'];
                // Correctly joining rooms table to get images and features
                $stmt = $pdo->prepare("SELECT r.*, rm.image, rm.room_type, rm.features FROM registration r LEFT JOIN rooms rm ON r.roomno = rm.room_no WHERE r.emailid = ? ORDER BY r.id DESC LIMIT 1");
                $stmt->execute([$uemail]);
                $row = $stmt->fetch();
                
                if($row && $row['status'] == 'Confirmed') {
                ?>
                <div class="row">
                    <!-- Room Visuals -->
                    <div class="col-lg-5 mb-4">
                        <div class="residence-card p-3 shadow-lg h-100">
                            <img src="../uploads/rooms/<?php echo $row['image'] ?: 'default.jpg'; ?>" class="room-hero-img shadow" alt="Room Image">
                            <div class="mt-4 px-3">
                                <h1 class="text-white font-weight-bold mb-1">Elite Suite #<?php echo $row['roomno']; ?></h1>
                                <p class="text-primary h5 mb-4"><?php echo $row['room_type']; ?> Platinum Configuration</p>
                                <div class="badge badge-pill border border-primary text-primary py-2 px-4 mb-2 shadow-sm">
                                    <i class="fas fa-calendar-check mr-2"></i> RESIDENCY SECURED ON <?php echo strtoupper(date('d M, Y', strtotime($row['postingDate']))); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Room Technicals -->
                    <div class="col-lg-7 mb-4">
                        <div class="residence-card p-4 shadow-lg h-100">
                            <h4 class="text-white mb-4 d-flex align-items-center"><i class="fas fa-shield-alt mr-3 text-info"></i> SECURE CONTRACT DETAILS</h4>
                            
                            <div class="row px-2">
                                <div class="col-md-6 detail-row">
                                    <div class="detail-label">Occupancy Configuration</div>
                                    <div class="detail-value"><?php echo $row['seater']; ?> Seater Elite Sharing</div>
                                </div>
                                <div class="col-md-6 detail-row">
                                    <div class="detail-label">Residence Authority</div>
                                    <div class="detail-value text-info"><?php echo $row['duration']; ?> Months Fixed Term</div>
                                </div>
                                <div class="col-md-6 detail-row">
                                    <div class="detail-label">Access Commencement</div>
                                    <div class="detail-value"><?php echo date('d M, Y', strtotime($row['stayfrom'])); ?></div>
                                </div>
                                <div class="col-md-6 detail-row">
                                    <div class="detail-label">Nutrition Service</div>
                                    <div class="detail-value text-<?php echo ($row['foodstatus']==1)?'success':'warning'; ?>">
                                        <?php echo ($row['foodstatus']==1) ? 'Standard Premium Dining' : 'No Active Plan'; ?>
                                    </div>
                                </div>
                                <div class="col-md-6 detail-row">
                                    <div class="detail-label">Fiscal Commitment / Mo</div>
                                    <div class="detail-value">₹<?php echo number_format($row['feespm']); ?></div>
                                </div>
                                <div class="col-md-6 detail-row">
                                    <div class="detail-label">Total Contract Liability</div>
                                    <div class="detail-value text-success font-weight-bold">₹<?php echo number_format($row['total_amount']); ?></div>
                                </div>
                                <div class="col-md-12 detail-row">
                                    <div class="detail-label text-primary">Identity Verification Path</div>
                                    <div class="detail-value small text-white-50"><?php echo $row['id_proof']; ?></div>
                                </div>
                            </div>

                            <div class="mt-5 px-2">
                                <h6 class="text-white-50 small text-uppercase font-weight-bold mb-3">Residential Suite Amenities</h6>
                                <div class="d-flex flex-wrap">
                                    <?php 
                                    $feats = explode(',', $row['features']);
                                    foreach($feats as $f) {
                                        echo "<span class='badge badge-dark border border-secondary px-3 py-2 mr-2 mb-2'><i class='fas fa-cube text-primary mr-1 opacity-50'></i> ".trim($f)."</span>";
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="mt-4 p-3 bg-primary-transparent rounded border border-primary-10">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3 glass-circle border border-primary d-flex align-items-center justify-content-center shadow" style="width: 45px; height: 45px; background: rgba(106, 17, 203, 0.1); border-radius: 50%;">
                                        <i class="fas fa-id-badge text-primary h4 mb-0"></i>
                                    </div>
                                    <div>
                                        <p class="text-white mb-0 font-weight-bold"><?php echo $row['firstName'] . ' ' . $row['lastName']; ?></p>
                                        <small class="text-white-50">Resident UID: <?php echo $row['regno']; ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                } else if($row) { ?>
                <div class="row justify-content-center mt-5">
                    <div class="col-md-8 text-center py-5">
                        <div class="residence-card p-5 shadow-lg">
                            <i class="fas fa-clock fa-5x text-warning opacity-20 mb-4 d-block"></i>
                            <h2 class="text-white mb-3">Residency Activation Pending</h2>
                            <p class="text-white-50 mb-5 h5 font-weight-light">Your application for Suite #<?php echo $row['roomno']; ?> is in the processing pipeline.<br> 
                            Current Phase: <strong class="text-info"><?php echo $row['status']; ?></strong></p>
                            <div class="d-flex justify-content-center">
                                <a href="fees.php" class="btn btn-primary btn-lg rounded-pill px-5 shadow mr-3">
                                    <i class="fas fa-credit-card mr-2"></i>GO TO PAYMENTS
                                </a>
                                <a href="dashboard.php" class="btn btn-outline-light btn-lg rounded-pill px-5">BACK TO HUB</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                } else { ?>
                <div class="row justify-content-center mt-5">
                    <div class="col-md-6 text-center py-5">
                        <div class="residence-card p-5 shadow-lg">
                            <i class="fas fa-door-closed fa-5x text-muted opacity-20 mb-4 d-block"></i>
                            <h2 class="text-white mb-2">No Active Residency Found</h2>
                            <p class="text-white-50 mb-5">You have not submitted a suite reservation request. Start your journey by exploring our premium residential modules.</p>
                            <a href="room-list.php" class="btn btn-primary btn-lg rounded-pill px-5 shadow">
                                <i class="fas fa-search mr-2"></i>EXPLORE ELITE SUITES
                            </a>
                        </div>
                    </div>
                </div>
                <?php } ?>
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