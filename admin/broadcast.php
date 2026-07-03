<?php
session_start();
include('../includes/dbconn.php');
include('../includes/check-login.php');
check_login();

if(isset($_POST['send'])) {
    $msg = $_POST['message'];
    $query = "INSERT INTO notifications (message) VALUES (?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('s', $msg);
    if($stmt->execute()) {
        echo "<script>alert('Message broadcasted to all students!');</script>";
    }
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Broadcast Center - Elite Admin</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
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
                <h3 class="page-title text-white mb-4 elite-logo">📢 Notice & Broadcast Center</h3>
                
                <div class="row">
                    <div class="col-lg-5 mb-4">
                        <div class="card glass-card h-100 border-0 shadow-lg">
                            <div class="card-body">
                                <h4 class="card-title text-white mb-4"><i class="fas fa-paper-plane mr-2 text-primary"></i>New Broadcast</h4>
                                <form method="post">
                                    <div class="form-group mb-4">
                                        <label class="text-white-50">ANNOUNCEMENT MESSAGE</label>
                                        <textarea name="message" class="form-control" rows="8" placeholder="Type the notification details for all students..." required></textarea>
                                    </div>
                                    <button type="submit" name="send" class="btn btn-primary btn-lg btn-block rounded-pill shadow">
                                        <i class="fas fa-bullhorn mr-2"></i>Publish Announcement
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7 mb-4">
                        <div class="card glass-card h-100 border-0 shadow-lg">
                            <div class="card-body">
                                <h4 class="card-title text-white mb-4"><i class="fas fa-history mr-2 text-info"></i>Broadcast history</h4>
                                <div class="table-responsive">
                                    <table class="table table-dark table-hover border-secondary">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th class="border-0">#</th>
                                                <th class="border-0">Message</th>
                                                <th class="border-0">Sent On</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-white-50">
                                            <?php
                                            $ret = "SELECT * FROM notifications ORDER BY created_at DESC";
                                            $stmt = $mysqli->query($ret);
                                            $cnt = 1;
                                            while($row = $stmt->fetch_assoc()) {
                                            ?>
                                            <tr class="border-bottom border-secondary">
                                                <td><?php echo $cnt++; ?></td>
                                                <td><?php echo (strlen($row['message']) > 80) ? substr($row['message'], 0, 80).'...' : $row['message']; ?></td>
                                                <td><small><?php echo date('d M, Y', strtotime($row['created_at'])); ?></small></td>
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
</body>
</html>
