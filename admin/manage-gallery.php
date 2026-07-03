<?php
session_start();
include('../includes/dbconn.php');
include('../includes/check-login.php');
check_login();

if(isset($_POST['upload'])) {
    $title = $_POST['title'];
    $image = $_FILES['hostel_img']['name'];
    $image_tmp = $_FILES['hostel_img']['tmp_name'];
    $target = "../uploads/hostel/" . basename($image);

    $query = "INSERT INTO hostel_gallery (title, image_path) VALUES (?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ss', $title, $image);
    
    if ($stmt->execute() && move_uploaded_file($image_tmp, $target)) {
        echo "<script>alert('Image added to gallery');</script>";
    } else {
        echo "<script>alert('Failed to upload image');</script>";
    }
}

if(isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $query = "DELETE FROM hostel_gallery WHERE id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    echo "<script>alert('Image deleted from gallery');</script>";
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Hostel Gallery - Hostel Management System</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../assets/extra-libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
    <style>
        .gallery-card img {
            height: 200px;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
            transition: transform 0.3s ease;
        }
        .gallery-card:hover img {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <header class="topbar" data-navbarbg="skin6">
            <?php include 'includes/navigation.php'?>
        </header>
        <aside class="left-sidebar" data-sidebarbg="skin6">
            <div class="scroll-sidebar" data-sidebarbg="skin6">
                <?php include 'includes/sidebar.php'?>
            </div>
        </aside>
        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-7 align-self-center">
                        <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Hostel Gallery Management</h4>
                    </div>
                    <div class="col-5 align-self-center text-right">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#uploadModal">Upload New Image</button>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <?php
                    $ret = "SELECT * FROM hostel_gallery ORDER BY created_at DESC";
                    $stmt = $mysqli->prepare($ret);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    while($row = $res->fetch_object()) {
                    ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card gallery-card shadow-sm h-100">
                            <img src="../uploads/hostel/<?php echo $row->image_path; ?>" class="card-img-top" alt="Hostel Image">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <h6 class="card-title mb-0 text-truncate"><?php echo $row->title; ?></h6>
                                <a href="manage-gallery.php?del=<?php echo $row->id; ?>" class="text-danger" onclick="return confirm('Delete this image?');"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <?php include '../includes/footer.php' ?>
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="uploadModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Upload Hostel Image</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <form method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Image Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Garden View" required>
                        </div>
                        <div class="form-group">
                            <label>Select Image</label>
                            <input type="file" name="hostel_img" class="form-control-file border" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
                        <button type="submit" name="upload" class="btn btn-success">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../dist/js/app-style-switcher.js"></script>
    <script src="../dist/js/feather.min.js"></script>
    <script src="../assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="../dist/js/sidebarmenu.js"></script>
    <script src="../dist/js/custom.min.js"></script>
</body>
</html>
