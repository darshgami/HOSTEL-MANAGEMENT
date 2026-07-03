<?php
session_start();
include('../includes/dbconn.php');
include('../includes/check-login.php');
check_login();

if(isset($_POST['add_fee'])) {
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $query = "INSERT INTO fees (student_id, amount, status) VALUES (?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('iis', $student_id, $amount, $status);
    $stmt->execute();
    echo "<script>alert('Fee record added');</script>";
}

if(isset($_GET['pay'])) {
    $id = intval($_GET['pay']);
    $query = "UPDATE fees SET status = 'Paid' WHERE id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    echo "<script>alert('Fee marked as Paid');</script>";
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fee Management - Elite Admin</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link href="../assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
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
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h3 class="page-title text-white elite-logo">💰 Fee Management System</h3>
                    <button class="btn btn-primary rounded-pill px-4 shadow" data-toggle="modal" data-target="#addFeeModal">
                        <i class="fas fa-plus-circle mr-2"></i>New Fee Record
                    </button>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card glass-card border-0 shadow-lg">
                            <div class="card-body">
                                <h4 class="card-title text-white mb-4"><i class="fas fa-file-invoice-dollar mr-2 text-info"></i>Student Payment Records</h4>
                                <div class="table-responsive">
                                    <table id="zero_config" class="table table-dark table-hover no-wrap border-secondary">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th class="border-0">#</th>
                                                <th class="border-0">Student RegNo</th>
                                                <th class="border-0">Amount</th>
                                                <th class="border-0">Status</th>
                                                <th class="border-0">Date Issued</th>
                                                <th class="border-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-white-50">
                                            <?php
                                            $ret = "SELECT f.*, u.regNo, u.firstName FROM fees f JOIN userregistration u ON f.student_id = u.id ORDER BY f.date DESC";
                                            $stmt = $mysqli->prepare($ret);
                                            $stmt->execute();
                                            $res = $stmt->get_result();
                                            $cnt = 1;
                                            while($row = $res->fetch_object()) {
                                            ?>
                                            <tr class="border-bottom border-secondary">
                                                <td><?php echo $cnt; ?></td>
                                                <td class="font-weight-bold text-white"><?php echo $row->regNo; ?> (<?php echo $row->firstName; ?>)</td>
                                                <td class="text-success font-weight-bold">₹<?php echo number_format($row->amount); ?></td>
                                                <td>
                                                    <?php if($row->status == 'Pending') { ?>
                                                        <span class="badge badge-pill badge-danger px-3 py-1">Pending</span>
                                                    <?php } else { ?>
                                                        <span class="badge badge-pill badge-success px-3 py-1">Verified Paid</span>
                                                    <?php } ?>
                                                </td>
                                                <td><small><?php echo date('d M, Y', strtotime($row->date)); ?></small></td>
                                                <td>
                                                    <?php if($row->status == 'Pending') { ?>
                                                        <a href="manage-fees.php?pay=<?php echo $row->id; ?>" class="btn btn-sm btn-info rounded-pill px-3">
                                                            Mark Paid
                                                        </a>
                                                    <?php } else { ?>
                                                        <i class="fas fa-check-circle text-success"></i>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php $cnt++; } ?>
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

    <!-- Modal -->
    <div id="addFeeModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content glass-card border-secondary text-white">
                <div class="modal-header border-secondary">
                    <h4 class="modal-title text-white">Create New Fee Invoice</h4>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <form method="post">
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="text-white-50">STUDENT SELECTION</label>
                            <select name="student_id" class="form-control" required style="background: #1a1a1a; color: white; border-color: #333;">
                                <option value="">Select Student...</option>
                                <?php
                                $sret = "SELECT id, regNo, firstName FROM userregistration";
                                $sstmt = $mysqli->query($sret);
                                while($srow = $sstmt->fetch_assoc()) {
                                    echo "<option value='".$srow['id']."'>".$srow['regNo']." - ".$srow['firstName']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="text-white-50">BILLED AMOUNT (₹)</label>
                            <input type="number" name="amount" class="form-control" required placeholder="e.g. 5000" style="background: #1a1a1a; color: white; border-color: #333;">
                        </div>
                        <div class="form-group">
                            <label class="text-white-50">PAYMENT STATUS</label>
                            <select name="status" class="form-control" required style="background: #1a1a1a; color: white; border-color: #333;">
                                <option value="Pending">Pending</option>
                                <option value="Paid">Paid</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-dark" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_fee" class="btn btn-primary px-4 rounded-pill">Create Invoice</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../assets/extra-libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../dist/js/custom.min.js"></script>
    <script>
        $(function () {
            $('#zero_config').DataTable({
                "pageLength": 10
            });
        });
    </script>
</body>
</html>
