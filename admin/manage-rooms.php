<?php
session_start();
include('../includes/pdocon.php');
include('../includes/check-login.php');
check_login();

if(isset($_GET['del'])){
    $id = intval($_GET['del']);
    $stmt = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
    if($stmt->execute([$id])){
        echo "<script>alert('Room record has been permanently removed.'); window.location='manage-rooms.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elite Room Management - Admin</title>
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
                <div class="d-md-flex align-items-center justify-content-between mb-5">
                    <div>
                        <h3 class="page-title text-white elite-logo">📦 SUITE INVENTORY</h3>
                        <p class="text-white-50">Manage and oversee all residential modules within the hostel system.</p>
                    </div>
                    <a href="add-rooms.php" class="btn btn-primary d-flex align-items-center rounded-pill px-4 shadow-lg">
                        <i class="fas fa-plus-circle mr-2"></i> Add New Suite
                    </a>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card admin-card shadow-lg">
                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table id="zero_config" class="table table-dark table-hover no-wrap border-secondary-transparent">
                                        <thead class="text-white-50 small text-uppercase font-weight-bold">
                                            <tr>
                                                <th>Ref</th>
                                                <th>Visual</th>
                                                <th>Suite No</th>
                                                <th>Class</th>
                                                <th>Seater</th>
                                                <th>Available</th>
                                                <th>Monthly Fee</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-white">
                                            <?php
                                            $stmt = $pdo->query("SELECT * FROM rooms");
                                            $cnt = 1;
                                            while($row = $stmt->fetch()){
                                            ?>
                                            <tr class="align-middle border-bottom border-secondary-transparent">
                                                <td><?php echo $cnt++; ?></td>
                                                <td>
                                                    <img src="../uploads/rooms/<?php echo $row['image'] ?: 'default.jpg'; ?>" alt="Suite" class="rounded shadow-sm" width="70" height="45" style="object-fit:cover;">
                                                </td>
                                                <td class="font-weight-bold">Suite <?php echo $row['room_no']; ?></td>
                                                <td>
                                                    <span class="badge <?php echo $row['room_type'] == 'AC' ? 'badge-primary' : 'badge-secondary'; ?> px-3 py-1">
                                                        <?php echo $row['room_type']; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $row['seater']; ?> Seats</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="progress mr-2" style="height: 5px; width: 50px; background: rgba(255,255,255,0.1);">
                                                            <?php 
                                                            $perc = ($row['available_beds'] / $row['seater']) * 100;
                                                            ?>
                                                            <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $perc; ?>%"></div>
                                                        </div>
                                                        <small><?php echo $row['available_beds']; ?> Left</small>
                                                    </div>
                                                </td>
                                                <td class="text-info font-weight-bold">₹<?php echo number_format($row['fees']); ?></td>
                                                <td class="text-center">
                                                    <a href="edit-room.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-light btn-sm mr-1 shadow-sm" title="Modify"><i class="fas fa-edit"></i></a>
                                                    <a href="manage-rooms.php?del=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm shadow-sm" title="Remove" onclick="return confirm('DANGER: Permanently remove this suite from inventory?');"><i class="fas fa-trash-alt"></i></a>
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
            $('#zero_config').DataTable({
                "pageLength": 10,
                "language": {
                    "search": "Filter Suites:",
                    "paginate": { "previous": "<i class='fas fa-angle-left'></i>", "next": "<i class='fas fa-angle-right'></i>" }
                }
            });
        });
    </script>
</body>
</html>