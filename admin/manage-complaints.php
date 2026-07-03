<?php
session_start();
include('../includes/dbconn.php');
include('../includes/check-login.php');
check_login();

if(isset($_GET['solve'])) {
    $id = intval($_GET['solve']);
    $query = "UPDATE complaints SET status = 'Solved' WHERE id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    echo "<script>alert('Complaint marked as solved');</script>";
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Complaints - Elite Admin</title>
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
                <h3 class="page-title text-white mb-4 elite-logo">🛠 Student Support Tickets</h3>
                
                <div class="row">
                    <div class="col-12">
                        <div class="card glass-card border-0 shadow-lg">
                            <div class="card-body">
                                <h4 class="card-title text-white mb-4"><i class="fas fa-headset mr-2 text-warning"></i>Open Support Complaints</h4>
                                <div class="table-responsive">
                                    <table id="zero_config" class="table table-dark table-hover no-wrap border-secondary">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th class="border-0">#</th>
                                                <th class="border-0">Student Name</th>
                                                <th class="border-0">Message</th>
                                                <th class="border-0">Status</th>
                                                <th class="border-0">Date</th>
                                                <th class="border-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-white-50">
                                            <?php
                                            $ret = "SELECT c.*, u.firstName, u.lastName FROM complaints c JOIN userregistration u ON c.student_id = u.id ORDER BY c.created_at DESC";
                                            $stmt = $mysqli->prepare($ret);
                                            $stmt->execute();
                                            $res = $stmt->get_result();
                                            $cnt = 1;
                                            while($row = $res->fetch_object()) {
                                            ?>
                                            <tr class="border-bottom border-secondary">
                                                <td><?php echo $cnt; ?></td>
                                                <td class="font-weight-bold text-white"><?php echo $row->firstName." ".$row->lastName; ?></td>
                                                <td><?php echo (strlen($row->message) > 50) ? substr($row->message, 0, 50).'...' : $row->message; ?></td>
                                                <td>
                                                    <?php if($row->status == 'Pending') { ?>
                                                        <span class="badge badge-pill badge-warning px-3 py-1">Pending</span>
                                                    <?php } else { ?>
                                                        <span class="badge badge-pill badge-success px-3 py-1">Solved</span>
                                                    <?php } ?>
                                                </td>
                                                <td><small><?php echo date('d M, Y', strtotime($row->created_at)); ?></small></td>
                                                <td>
                                                    <?php if($row->status == 'Pending') { ?>
                                                        <a href="manage-complaints.php?solve=<?php echo $row->id; ?>" class="btn btn-sm btn-success rounded-pill px-3">
                                                            <i class="fas fa-check mr-1"></i> Resolve
                                                        </a>
                                                    <?php } else { ?>
                                                        <i class="fas fa-check-double text-success"></i>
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

    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../assets/extra-libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../dist/js/custom.min.js"></script>
    <script>
        $(function () {
            $('#zero_config').DataTable({
                "pageLength": 10,
                "ordering": false
            });
        });
    </script>
</body>
</html>
