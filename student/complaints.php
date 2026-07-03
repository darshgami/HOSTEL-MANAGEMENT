<?php
session_start();
include('../includes/pdocon.php');
include('../includes/check-login.php');
check_login();

$uid = $_SESSION['id'];

if(isset($_POST['submit'])) {
    $message = $_POST['complaint'];
    $status = "Pending";
    
    $query = "INSERT INTO complaints (student_id, message, status) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($query);
    if($stmt->execute([$uid, $message, $status])) {
        echo "<script>alert('Complaint submitted successfully'); window.location='complaints.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Support Center - Elite Student</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .support-card {
            background: rgba(30, 15, 60, 0.5) !important;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff !important;
            border-radius: 12px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.05);
            border-color: #6a11cb;
            box-shadow: 0 0 15px rgba(106, 17, 203, 0.3);
        }
        .status-pill {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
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
                    <h3 class="page-title text-white mb-1 elite-logo">🛠 SUPPORT CENTER</h3>
                    <p class="text-white-50">Report issues or request assistance from our dedicated support team.</p>
                </div>

                <div class="row">
                    <!-- File a Complaint -->
                    <div class="col-lg-5 mb-4 text-left">
                        <div class="card support-card h-100 shadow-lg border-bottom border-warning" style="border-bottom-width: 5px !important;">
                            <div class="card-body p-4">
                                <h4 class="text-white mb-4"><i class="fas fa-edit mr-2 text-warning"></i> New Support Ticket</h4>
                                <form method="post">
                                    <div class="form-group mb-4">
                                        <label class="text-white-50 small mb-2 uppercase">DESCRIBE THE ISSUE</label>
                                        <textarea name="complaint" class="form-control" rows="8" placeholder="Please provide specific details (e.g. WiFi connectivity issue, leaking faucet...)" required></textarea>
                                    </div>
                                    <button type="submit" name="submit" class="btn btn-warning btn-lg btn-block rounded-pill text-dark font-weight-bold shadow-lg">
                                        SUBMIT TICKET <i class="fas fa-paper-plane ml-2"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Complaint History -->
                    <div class="col-lg-7 mb-4 text-left">
                        <div class="card support-card h-100 shadow-lg border-bottom border-primary" style="border-bottom-width: 5px !important;">
                            <div class="card-body p-4">
                                <h4 class="text-white mb-4"><i class="fas fa-history mr-2 text-primary"></i> Recent Ticket Status</h4>
                                <div class="table-responsive">
                                    <table class="table table-dark table-hover border-secondary-transparent">
                                        <thead class="text-white-50 small text-uppercase">
                                            <tr>
                                                <th>Reference</th>
                                                <th>Date</th>
                                                <th>Issue Summary</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-white">
                                            <?php
                                            $stmt = $pdo->prepare("SELECT * FROM complaints WHERE student_id = ? ORDER BY created_at DESC");
                                            $stmt->execute([$uid]);
                                            $rows = $stmt->fetchAll();
                                            if(count($rows) > 0) {
                                                foreach($rows as $row) {
                                                ?>
                                                <tr class="align-middle border-bottom border-secondary-transparent">
                                                    <td class="text-nowrap"><small class="text-primary font-weight-bold">#TKT-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></small></td>
                                                    <td class="text-nowrap"><small><?php echo date('d M', strtotime($row['created_at'])); ?></small></td>
                                                    <td><?php echo (strlen($row['message']) > 45) ? substr($row['message'], 0, 45).'...' : $row['message']; ?></td>
                                                    <td>
                                                        <?php if($row['status'] == 'Pending') { ?>
                                                            <span class="status-pill bg-warning text-dark">Review</span>
                                                        <?php } else { ?>
                                                            <span class="status-pill bg-success text-white">Resolved</span>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                                <?php }
                                            } else {
                                                echo "<tr><td colspan='4' class='text-center py-5'>
                                                    <i class='fas fa-check-circle fa-4x text-muted opacity-10 mb-3 d-block'></i>
                                                    <p class='text-white-50'>No active support tickets found.</p>
                                                </td></tr>";
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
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
