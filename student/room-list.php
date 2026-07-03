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
    <title>Room Gallery - Elite Student</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/1.10.0/css/lightgallery.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .room-card {
            background: rgba(45, 25, 80, 0.5) !important;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
        }
        .room-card:hover {
            transform: translateY(-10px);
            border-color: #6a11cb;
            box-shadow: 0 15px 35px rgba(106, 17, 203, 0.4);
        }
        .room-img {
            height: 220px;
            object-fit: cover;
            cursor: pointer;
            transition: all 0.5s ease;
        }
        .room-card:hover .room-img {
            transform: scale(1.05);
        }
        .feature-badge {
            background: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .price-tag {
            font-size: 1.4rem;
            font-weight: 800;
            color: #00d2ff;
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
                <div class="d-md-flex align-items-center justify-content-between mb-5">
                    <div>
                        <h2 class="page-title text-white elite-logo">🌆 ROOM GALLERY</h2>
                        <p class="text-white-50">Explore our premium suites and find your perfect residence.</p>
                    </div>
                    <div class="btn-group shadow-lg rounded-pill p-1" style="background: rgba(0,0,0,0.2);">
                        <button class="btn filter-btn btn-outline-light active" onclick="filterRooms('all')">All</button>
                        <button class="btn filter-btn btn-outline-light" onclick="filterRooms('AC')">AC Suites</button>
                        <button class="btn filter-btn btn-outline-light" onclick="filterRooms('Non-AC')">Standard</button>
                    </div>
                </div>

                <div class="row" id="roomContainer">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM rooms");
                    while($row = $stmt->fetch()) {
                        $available = $row['available_beds'];
                        $is_full = ($available <= 0);
                    ?>
                    <div class="col-xl-4 col-lg-6 col-md-6 mb-4 room-item" data-type="<?php echo $row['room_type']; ?>">
                        <div class="card room-card text-white h-100 position-relative">
                            <div class="available-badge position-absolute" style="top:15px; right:15px; z-index:10;">
                                <span class="badge <?php echo $is_full ? 'badge-danger' : 'badge-success'; ?> px-3 py-2 rounded-pill shadow">
                                    <?php echo $is_full ? 'Fully Booked' : $available . ' Beds Left'; ?>
                                </span>
                            </div>
                            <div class="img-container overflow-hidden">
                                <img src="../uploads/rooms/<?php echo $row['image'] ?: 'default.jpg'; ?>" class="card-img-top room-img" alt="Room <?php echo $row['room_no']; ?>">
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h4 class="font-weight-bold mb-0">Elite Suite <?php echo $row['room_no']; ?></h4>
                                        <span class="text-white-50 small"><?php echo $row['seater']; ?> Seater Accommodation</span>
                                    </div>
                                    <span class="badge <?php echo $row['room_type'] == 'AC' ? 'badge-primary' : 'badge-secondary'; ?> px-2 py-1">
                                        <?php echo $row['room_type']; ?>
                                    </span>
                                </div>
                                <div class="mb-4">
                                    <?php 
                                    $feats = explode(',', $row['features']);
                                    foreach($feats as $f) {
                                        echo "<span class='badge feature-badge mr-1 mb-1'><i class='fas fa-check small mr-1'></i> ".trim($f)."</span>";
                                    }
                                    ?>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary">
                                    <div class="price-tag">₹<?php echo $row['fees']; ?><small class="text-white-50 small">/mo</small></div>
                                    <div class="d-flex">
                                        <button class="btn btn-outline-light btn-sm mr-2 px-3 rounded-pill" onclick='showRoomDetails(<?php echo json_encode($row); ?>)'>
                                            <i class="fas fa-expand-alt mr-1"></i> Details
                                        </button>
                                        <?php if(!$is_full): ?>
                                            <a href="book-hostel.php" class="btn btn-primary btn-sm px-3 rounded-pill shadow-sm">
                                                Book Now <i class="fas fa-arrow-right ml-1"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <?php include '../includes/footer.php' ?>
        </div>
    </div>

    <!-- Room Details Modal -->
    <div class="modal fade" id="roomDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content glass-card border-0">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title text-white" id="modalRoomTitle">Room Details</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-0">
                    <div class="row no-gutters">
                        <div class="col-md-6">
                            <img id="modalRoomImg" src="" class="img-fluid h-100" style="object-fit: cover;">
                        </div>
                        <div class="col-md-6 p-4">
                            <div class="badge badge-primary mb-2" id="modalRoomType">--</div>
                            <h2 class="text-white font-weight-bold mb-3" id="modalRoomNo">Room #00</h2>
                            <p class="text-white-50 mb-4" id="modalRoomDesc">Full luxury suite with all modern amenities. Perfect for high-performance students looking for a quiet and comfortable stay.</p>
                            
                            <div class="mb-4">
                                <h6 class="text-white-50 small text-uppercase font-weight-bold mb-3">Suite Features</h6>
                                <div id="modalFeatures"></div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-auto mt-5">
                                <div class="price-tag h2" id="modalPrice">₹0</div>
                                <a href="book-hostel.php" class="btn btn-primary btn-lg rounded-pill px-4 shadow">BOOK THIS SUITE</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../dist/js/custom.min.js"></script>
    <script src="../dist/js/feather.min.js"></script>
    <script src="../dist/js/sidebarmenu.js"></script>
    <script>
        function filterRooms(type) {
            $('.filter-btn').removeClass('active');
            $(event.target).addClass('active');
            
            if(type == 'all') {
                $('.room-item').fadeIn(500);
            } else {
                $('.room-item').fadeOut(200, function() {
                    $('.room-item[data-type="'+type+'"]').fadeIn(500);
                });
            }
        }

        function showRoomDetails(room) {
            $('#modalRoomNo').text('Elite Suite ' + room.room_no);
            $('#modalRoomType').text(room.room_type);
            $('#modalRoomImg').attr('src', '../uploads/rooms/' + (room.image || 'default.jpg'));
            $('#modalPrice').text('₹' + room.fees);
            
            var featuresHtml = '';
            var feats = room.features.split(',');
            feats.forEach(function(f) {
                featuresHtml += '<div class="text-white small mb-1"><i class="fas fa-check-circle text-primary mr-2"></i>' + f.trim() + '</div>';
            });
            $('#modalFeatures').html(featuresHtml);

            $('#roomDetailsModal').modal('show');
        }
    </script>
</body>
</html>
