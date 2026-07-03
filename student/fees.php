<?php
session_start();
include('../includes/pdocon.php');
include('../includes/check-login.php');
check_login();

$uemail = $_SESSION['login'];

// Handle Residency Payment & Activation
if(isset($_POST['pay_residency'])){
    $reg_id = $_POST['reg_id'];
    
    // 1. Get Room No to reduce beds
    $stmt_get = $pdo->prepare("SELECT roomno FROM registration WHERE id = ? AND emailid = ?");
    $stmt_get->execute([$reg_id, $uemail]);
    $reg_data = $stmt_get->fetch();
    
    if($reg_data){
        $roomno = $reg_data['roomno'];
        
        // 2. Update Status to Confirmed
        $stmt_upd = $pdo->prepare("UPDATE registration SET status = 'Confirmed' WHERE id = ?");
        if($stmt_upd->execute([$reg_id])){
            
            // 3. Subtract Bed from Rooms
            $stmt_bed = $pdo->prepare("UPDATE rooms SET available_beds = available_beds - 1 WHERE room_no = ? AND available_beds > 0");
            $stmt_bed->execute([$roomno]);
            
            // 4. Create initial fee record for tracking
            $stmt_reg = $pdo->prepare("SELECT total_amount, id FROM registration WHERE id = ?");
            $stmt_reg->execute([$reg_id]);
            $rd = $stmt_reg->fetch();
            
            // Check if fees table has student_id
            $stmt_fee = $pdo->prepare("INSERT INTO fees (student_id, amount, status) VALUES (?, ?, 'Paid')");
            $stmt_fee->execute([$_SESSION['id'], $rd['total_amount']]);
            
            echo "<script>alert('Elite Residency Secured! Your payment has been confirmed and room assigned.'); window.location='room-details.php';</script>";
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Financial Portal - Elite HMS</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass-card {
            background: rgba(30, 15, 60, 0.6) !important;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 25px;
        }
        .status-tracker {
            border-left: 2px dashed rgba(255,255,255,0.1);
            padding-left: 30px;
            position: relative;
        }
        .step-pill {
            position: absolute;
            left: -11px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #2c1a4d;
            border: 4px solid #110826;
        }
        .step-pill.active { background: #6a11cb; box-shadow: 0 0 10px #6a11cb; border-color: rgba(255,255,255,0.2); }
        .btn-pay {
            background: linear-gradient(90deg, #2ecc71 0%, #27ae60 100%);
            border: none;
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-pay:hover { transform: scale(1.05); box-shadow: 0 10px 20px rgba(46, 204, 113, 0.3); }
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
                    <h3 class="page-title text-white elite-logo">🏦 FINANCIAL & SETTLEMENTS</h3>
                    <p class="text-white-50">Manage your residency contracts, payments, and financial clearances.</p>
                </div>

                <?php
                $stmt = $pdo->prepare("SELECT * FROM registration WHERE emailid = ? ORDER BY id DESC LIMIT 1");
                $stmt->execute([$uemail]);
                $reg = $stmt->fetch();
                
                if($reg) {
                ?>
                <div class="row">
                    <!-- Status Tracking -->
                    <div class="col-lg-4 mb-4">
                        <div class="glass-card p-4 h-100 shadow-lg">
                            <h5 class="text-white mb-4"><i class="fas fa-tasks mr-2 text-primary"></i> Application Pipeline</h5>
                            <div class="status-tracker ml-2">
                                <div class="step mb-5">
                                    <div class="step-pill active"></div>
                                    <h6 class="text-white mb-1">Request Submitted</h6>
                                    <small class="text-white-50">Profile and identity verified for Suite <?php echo $reg['roomno']; ?></small>
                                </div>
                                <div class="step mb-5">
                                    <div class="step-pill <?php echo ($reg['status'] != 'Pending') ? 'active' : ''; ?>"></div>
                                    <h6 class="text-<?php echo ($reg['status'] != 'Pending') ? 'white' : 'white-50'; ?> mb-1">Administrative Approval</h6>
                                    <small class="text-white-50">Reviewing student eligibility and proof of ID</small>
                                </div>
                                <div class="step mb-0">
                                    <div class="step-pill <?php echo ($reg['status'] == 'Confirmed') ? 'active' : ''; ?>"></div>
                                    <h6 class="text-<?php echo ($reg['status'] == 'Confirmed') ? 'white' : 'white-50'; ?> mb-1">Residency Secured</h6>
                                    <small class="text-white-50">Final confirmation and room keys assignment</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contract Details -->
                    <div class="col-lg-8 mb-4">
                        <div class="glass-card p-4 shadow-lg border-bottom border-primary" style="border-bottom-width: 5px !important;">
                            <div class="d-md-flex align-items-center justify-content-between mb-4">
                                <h4 class="text-white mb-0"><i class="fas fa-file-contract mr-2 text-info"></i> Active Residency Contract</h4>
                                <span class="badge badge-pill border border-secondary text-white-50 px-3 py-1"><?php echo $reg['status']; ?> MODE</span>
                            </div>
                            
                            <div class="row mb-5">
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 rounded" style="background: rgba(255,255,255,0.02);">
                                        <label class="small text-uppercase text-white-50 d-block mb-1">Selected Module</label>
                                        <h5 class="text-white mb-0">Suite #<?php echo $reg['roomno']; ?> (<?php echo $reg['seater']; ?> Seater)</h5>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 rounded" style="background: rgba(255,255,255,0.02);">
                                        <label class="small text-uppercase text-white-50 d-block mb-1">Contract Duration</label>
                                        <h5 class="text-white mb-0"><?php echo $reg['duration']; ?> Months Engagement</h5>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 rounded" style="background: rgba(255,255,255,0.02);">
                                        <label class="small text-uppercase text-white-50 d-block mb-1">Total Fee Amount</label>
                                        <h2 class="text-success font-weight-bold mb-0">₹<?php echo number_format($reg['total_amount']); ?></h2>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 rounded" style="background: rgba(255,255,255,0.02);">
                                        <label class="small text-uppercase text-white-50 d-block mb-1">Current Balance</label>
                                        <h2 class="text-<?php echo ($reg['status'] == 'Confirmed') ? 'success' : 'danger'; ?> font-weight-bold mb-0">
                                            ₹<?php echo ($reg['status'] == 'Confirmed') ? '0' : number_format($reg['total_amount']); ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 p-4 rounded text-center" style="background: rgba(0,0,0,0.2);">
                                <?php if($reg['status'] == 'Pending') { ?>
                                    <i class="fas fa-hourglass-half fa-3x text-warning mb-3 opacity-50"></i>
                                    <h5 class="text-white">Request Under Administrative Review</h5>
                                    <p class="text-white-50 small">Payment will be enabled once your identity and profile are verified by our team.</p>
                                <?php } else if($reg['status'] == 'Accepted') { ?>
                                    <i class="fas fa-check-circle fa-3x text-success mb-3 opacity-50"></i>
                                    <h5 class="text-white">Profile Verified: Proceed to Payment</h5>
                                    <p class="text-white-50 mb-4">Your application is accepted. Complete the secure payment to finalize your room assignment.</p>
                                    <form method="post">
                                        <input type="hidden" name="reg_id" value="<?php echo $reg['id']; ?>">
                                        <button type="submit" name="pay_residency" class="btn btn-pay text-white px-5 shadow-lg">
                                            AUTHORIZE PAYMENT & SECURE ROOM <i class="fas fa-shield-alt ml-2"></i>
                                        </button>
                                    </form>
                                <?php } else if($reg['status'] == 'Confirmed') { ?>
                                    <i class="fas fa-award fa-4x text-primary mb-3"></i>
                                    <h4 class="text-white">Elite Residency Confirmed</h4>
                                    <p class="text-white-50 mb-4">You have successfully cleared all financial requirements for this contract.</p>
                                    <a href="room-details.php" class="btn btn-outline-info rounded-pill px-4">VIEW ROOM KEYPAD DETAILS</a>
                                <?php } else { ?>
                                    <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                                    <h5 class="text-white">Application Rejected</h5>
                                    <p class="text-white-50">Please contact the administration for more details on your application status.</p>
                                    <a href="book-hostel.php" class="btn btn-warning rounded-pill px-4 mt-2">RE-APPLY NOW</a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } else { ?>
                <div class="row justify-content-center">
                    <div class="col-md-6 text-center py-5">
                        <div class="glass-card p-5">
                            <i class="fas fa-wallet fa-5x text-muted opacity-20 mb-4"></i>
                            <h3 class="text-white mb-3">No Active Contracts</h3>
                            <p class="text-white-50 mb-5">You haven't applied for a residency yet. Start your journey by selecting a suite today.</p>
                            <a href="book-hostel.php" class="btn btn-primary btn-lg rounded-pill px-5">EXPLORE SUITES <i class="fas fa-arrow-right ml-2"></i></a>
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
    <script src="../dist/js/custom.min.js"></script>
    <script src="../dist/js/feather.min.js"></script>
    <script src="../dist/js/sidebarmenu.js"></script>
</body>
</html>
