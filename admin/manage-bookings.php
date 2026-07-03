<?php
session_start();
include('../includes/pdocon.php');
include('../includes/check-login.php');
check_login();

// Handle Approval / Rejection
if(isset($_GET['id']) && isset($_GET['action'])){
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    $status = ($action == 'approve') ? 'Accepted' : 'Rejected';
    
    $stmt = $pdo->prepare("UPDATE registration SET status = ? WHERE id = ?");
    if($stmt->execute([$status, $id])){
        echo "<script>alert('Booking ".ucfirst($status)." successfully.'); window.location='manage-bookings.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Elite Bookings - Admin</title>
    <link href="../assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .admin-card {
            background: rgba(30, 15, 60, 0.4) !important;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
        }
        .status-pill { padding: 5px 12px; border-radius: 50px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .bg-pending { background: #f39c12; color: #fff; }
        .bg-accepted { background: #2ecc71; color: #fff; }
        .bg-confirmed { background: #3498db; color: #fff; }
        .bg-rejected { background: #e74c3c; color: #fff; }
    </style>
</head>
<body>
    <div id="main-wrapper" data-theme="dark" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <header class="topbar" data-navbarbg="skin5">
             <?php include 'includes/navigation.php'?>
        </header>
        <aside class="left-sidebar" data-sidebarbg="skin5">
            <div class="scroll-sidebar" data-sidebarbg="skin5">
                <?php include 'includes/sidebar.php'?>
            </div>
        </aside>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="mb-5">
                    <h3 class="page-title text-white elite-logo">📜 RESIDENCY APPLICATIONS</h3>
                    <p class="text-white-50">Review and verify student residency requests, identity proofs, and payment status.</p>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card admin-card shadow-lg">
                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table id="bookings_table" class="table table-dark table-hover no-wrap border-secondary-transparent">
                                        <thead class="text-white-50 small text-uppercase">
                                            <tr>
                                                <th>Reference</th>
                                                <th>Student</th>
                                                <th>Room #</th>
                                                <th>Plan</th>
                                                <th>ID Proof</th>
                                                <th>Status</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-white">
                                            <?php
                                            $stmt = $pdo->query("SELECT * FROM registration ORDER BY postingDate DESC");
                                            while($row = $stmt->fetch()){
                                                $status_class = "bg-".strtolower($row['status']);
                                            ?>
                                            <tr class="align-middle border-bottom border-secondary-transparent">
                                                <td><small class="text-primary font-weight-bold">#REQ-<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></small></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="mr-3">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-weight: bold;">
                                                                <?php echo substr($row['firstName'], 0, 1); ?>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="font-weight-bold"><?php echo $row['firstName']." ".$row['lastName']; ?></div>
                                                            <small class="text-white-50"><?php echo $row['emailid']; ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>Suite <?php echo $row['roomno']; ?></td>
                                                <td><?php echo $row['duration']; ?> Mo Plan</td>
                                                <td>
                                                    <?php if($row['id_proof']){ ?>
                                                    <a href="../uploads/id_proofs/<?php echo $row['id_proof']; ?>" target="_blank" class="btn btn-outline-info btn-xs rounded-pill">
                                                        <i class="fas fa-eye mr-1"></i> VIEW ID
                                                    </a>
                                                    <?php } else { echo "None"; } ?>
                                                </td>
                                                <td>
                                                    <span class="status-pill <?php echo $status_class; ?>">
                                                        <?php echo $row['status']; ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <?php if($row['status'] == 'Pending'){ ?>
                                                        <a href="manage-bookings.php?id=<?php echo $row['id']; ?>&action=approve" class="btn btn-success btn-sm rounded-pill shadow-sm mr-1" onclick="return confirm('Accept this residency application?');"><i class="fas fa-check mr-1"></i> Accept</a>
                                                        <a href="manage-bookings.php?id=<?php echo $row['id']; ?>&action=reject" class="btn btn-danger btn-sm rounded-pill shadow-sm" onclick="return confirm('Decline this residency application?');"><i class="fas fa-times mr-1"></i> Reject</a>
                                                    <?php } else if($row['status'] == 'Accepted'){ ?>
                                                        <small class="text-white-50"><i class="fas fa-clock mr-1"></i> Awaiting Payment</small>
                                                    <?php } else if($row['status'] == 'Confirmed'){ ?>
                                                        <small class="text-success"><i class="fas fa-check-double mr-1"></i> Confirmed</small>
                                                    <?php } ?>
                                                    <a href="students-profile.php?id=<?php echo $row['id']; ?>" class="btn btn-light btn-sm rounded-circle ml-2 shadow-sm" title="Full Profile"><i class="fas fa-user"></i></a>
                                                </td>
                                            </tr>
                                            <?php } ?>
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
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../dist/js/custom.min.js"></script>
    <script src="../assets/extra-libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#bookings_table').DataTable({
                "pageLength": 10,
                "order": [[0, "desc"]],
                "language": {
                    "search": "Filter Applications:",
                    "paginate": { "previous": "<i class='fas fa-angle-left'></i>", "next": "<i class='fas fa-angle-right'></i>" }
                }
            });
        });
    </script>
</body>
</html>
