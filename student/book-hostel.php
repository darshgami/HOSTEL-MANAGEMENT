<?php
session_start();
include('../includes/pdocon.php');
include('../includes/check-login.php');
check_login();

$uemail = $_SESSION['login'];
// Check if already has a confirmed booking or pending one
$stmt_check = $pdo->prepare("SELECT status FROM registration WHERE emailid = ? AND status != 'Rejected' LIMIT 1");
$stmt_check->execute([$uemail]);
if($stmt_check->rowCount() > 0){
    $existing = $stmt_check->fetch();
    if($existing['status'] == 'Confirmed'){
        echo "<script>alert('You already have a confirmed residency!'); window.location='dashboard.php';</script>";
        exit;
    } else if($existing['status'] == 'Pending' || $existing['status'] == 'Accepted'){
        echo "<script>alert('You already have an active request being processed. Please check status in Fees section.'); window.location='fees.php';</script>";
        exit;
    }
}

if(isset($_POST['submit'])){
    $roomno = $_POST['room'];
    $seater = $_POST['seater'];
    $feespm = $_POST['fpm']; 
    $foodstatus = $_POST['foodstatus'];
    $stayfrom = $_POST['stayf'];
    $duration = $_POST['duration'];
    $total_amt = $_POST['ta'];
    $regno = $_POST['regno'];
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $contactno = $_POST['contact'];
    $emailid = $_POST['email'];
    $emcntno = $_POST['econtact'];
    $course = $_POST['course'];
    $gurname = $_POST['gname'];
    $gurrelation = $_POST['grelation'];
    $gurcntno = $_POST['gcontact'];
    $caddress = $_POST['address'];
    $ccity = $_POST['city'];
    $cpincode = $_POST['pincode'];
    
    // For simplicity, using corres as permanent if not specified
    $paddress = $_POST['address'];
    $pcity = $_POST['city'];
    $ppincode = $_POST['pincode'];

    // Handle ID Proof Upload
    $id_proof = "";
    if(!empty($_FILES["id_proof"]["name"])) {
        $id_proof = time().'_'.$_FILES["id_proof"]["name"];
        if(!is_dir("../uploads/id_proofs/")){
            mkdir("../uploads/id_proofs/", 0777, true);
        }
        move_uploaded_file($_FILES["id_proof"]["tmp_name"], "../uploads/id_proofs/".$id_proof);
    }

    $query = "INSERT INTO registration (roomno, seater, feespm, foodstatus, stayfrom, duration, total_amount, course, regno, firstName, middleName, lastName, gender, contactno, emailid, id_proof, egycontactno, guardianName, guardianRelation, guardianContactno, corresAddress, corresCIty, corresPincode, pmntAddress, pmntCity, pmntPincode, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'Pending')";
    $stmt = $pdo->prepare($query);
    
    if($stmt->execute([$roomno, $seater, $feespm, $foodstatus, $stayfrom, $duration, $total_amt, $course, $regno, $fname, $mname, $lname, $gender, $contactno, $emailid, $id_proof, $emcntno, $gurname, $gurrelation, $gurcntno, $caddress, $ccity, $cpincode, $paddress, $pcity, $ppincode])) {
        echo "<script>alert('Your Elite Residency request has been submitted to Admin Panel for verification.'); window.location='fees.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error in booking. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elite Residency Portal - HMS</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass-booking-card {
            background: rgba(30, 15, 60, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 40px;
        }
        .step-header {
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1.1rem;
            margin-bottom: 25px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff !important;
            border-radius: 12px;
            padding: 12px 18px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #6a11cb;
            box-shadow: 0 0 15px rgba(106, 17, 203, 0.3);
        }
        .btn-elite {
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            border: none;
            padding: 15px 40px;
            font-weight: 700;
            letter-spacing: 1px;
            border-radius: 50px;
            transition: all 0.4s ease;
        }
        .btn-elite:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(106, 17, 203, 0.5);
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
                <div class="row justify-content-center">
                    <div class="col-xl-11">
                        <div class="glass-booking-card shadow-lg mb-5">
                            <div class="text-center mb-5">
                                <h1 class="text-white elite-logo">🏰 APPLY FOR RESIDENCY</h1>
                                <p class="text-white-50">Complete your application. Admin review and payment are required for confirmation.</p>
                            </div>

                            <form method="post" enctype="multipart/form-data" id="bookingForm">
                                <div class="row text-left">
                                    <!-- Left Column: Form -->
                                    <div class="col-lg-8">
                                        <div class="step-header"><i class="fas fa-search-location mr-2"></i> 01. SELECT SUITE & PLAN</div>
                                        <div class="row">
                                            <div class="col-md-6 mb-4">
                                                <label>Preferred Room</label>
                                                <select class="form-control" name="room" id="room" required onchange="getRoomInfo(this.value)">
                                                    <option value="">-- Choose Your Suite --</option>
                                                    <?php 
                                                    $stmt_rm = $pdo->query("SELECT * FROM rooms ORDER BY room_no ASC");
                                                    while($row = $stmt_rm->fetch()) {
                                                        if($row['available_beds'] > 0) {
                                                            echo "<option value='".$row['room_no']."'>Room ".$row['room_no']." (".$row['room_type'].") - ".$row['available_beds']." Beds Left</option>";
                                                        } else {
                                                            echo "<option value='".$row['room_no']."' disabled>Room ".$row['room_no']." (FULL)</option>";
                                                        }
                                                    } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <label>Seater Capacity</label>
                                                <input type="text" name="seater" id="seater" class="form-control" readonly required>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-4">
                                                <label>Residency Commencement</label>
                                                <input type="date" name="stayf" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <label>Duration Plan</label>
                                                <select class="form-control" name="duration" id="duration" required onchange="calculateTotal()">
                                                    <option value="">Select Duration</option>
                                                    <option value="6">6 Months</option>
                                                    <option value="12">1 Year (Best Value)</option>
                                                    <option value="24">2 Years</option>
                                                    <option value="36">3 Years</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12 mb-4">
                                                <div class="p-4 rounded" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                                                    <label class="d-block text-white">Dining Service Selection</label>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="food1" name="foodstatus" value="1" class="custom-control-input" onchange="calculateTotal()">
                                                        <label class="custom-control-label" for="food1">Yes, Include Premium Dining (+ ₹2000/mo)</label>
                                                    </div>
                                                    <div class="custom-control custom-radio custom-control-inline ml-md-4">
                                                        <input type="radio" id="food0" name="foodstatus" value="0" class="custom-control-input" checked onchange="calculateTotal()">
                                                        <label class="custom-control-label" for="food0">No, Accommodation Only</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="step-header mt-5"><i class="fas fa-user-shield mr-2"></i> 02. IDENTITY & VERIFICATION</div>
                                        <?php	
                                        $aid = $_SESSION['id'];
                                        $ret_u = "SELECT * FROM userregistration WHERE id=?";
                                        $stmt_u = $pdo->prepare($ret_u);
                                        $stmt_u->execute([$aid]);
                                        $data = $stmt_u->fetch();
                                        ?>
                                        <div class="row">
                                            <div class="col-md-4 mb-4 text-left">
                                                <label>Ref No</label>
                                                <input type="text" name="regno" value="<?php echo $data['regNo']; ?>" class="form-control" readonly>
                                            </div>
                                            <div class="col-md-4 mb-4 text-left">
                                                <label>Full Name</label>
                                                <input type="text" name="fname" value="<?php echo $data['firstName'] . ' ' . $data['lastName']; ?>" class="form-control" readonly>
                                            </div>
                                            <div class="col-md-4 mb-4 text-left">
                                                <label>Email Access</label>
                                                <input type="text" name="email" value="<?php echo $data['email']; ?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                        
                                        <input type="hidden" name="mname" value="<?php echo $data['middleName']; ?>">
                                        <input type="hidden" name="lname" value="<?php echo $data['lastName']; ?>">
                                        <input type="hidden" name="gender" value="<?php echo $data['gender']; ?>">
                                        <input type="hidden" name="contact" value="<?php echo $data['contactNo']; ?>">

                                        <div class="row">
                                            <div class="col-md-6 mb-4 text-left">
                                                <label>Emergency Contact</label>
                                                <input type="text" name="econtact" class="form-control" required placeholder="+91 xxxxxxxxxx">
                                            </div>
                                            <div class="col-md-6 mb-4 text-left">
                                                <label>ID Proof (Upload Snapshot)</label>
                                                <input type="file" name="id_proof" class="form-control" required accept="image/*">
                                                <small class="text-white-50">Upload Aadhar, Passport or Student ID</small>
                                            </div>
                                        </div>

                                        <div class="step-header mt-5"><i class="fas fa-id-card mr-2"></i> 03. ACADEMIC & GUARDIAN</div>
                                        <div class="row">
                                            <div class="col-md-12 mb-4 text-left">
                                                <label>Assigned Program/Course</label>
                                                <input type="text" name="course" class="form-control" required placeholder="e.g. B.Tech Computer Science">
                                            </div>
                                            <div class="col-md-6 mb-4 text-left">
                                                <label>Guardian Name</label>
                                                <input type="text" name="gname" class="form-control" required>
                                            </div>
                                            <div class="col-md-6 mb-4 text-left">
                                                <label>Guardian Contact</label>
                                                <input type="text" name="gcontact" class="form-control" required>
                                            </div>
                                            <input type="hidden" name="grelation" value="Guardian">
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12 mb-4 text-left">
                                                <label>Home Address</label>
                                                <textarea name="address" class="form-control h-auto" rows="3" required placeholder="Full street address..."></textarea>
                                                <div class="row mt-2">
                                                    <div class="col-md-6"><input type="text" name="city" class="form-control" placeholder="City" required></div>
                                                    <div class="col-md-6"><input type="text" name="pincode" class="form-control" placeholder="Pincode" required></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Column: Summary -->
                                    <div class="col-lg-4">
                                        <div class="sticky-top" style="top: 100px;">
                                            <div id="room-preview-card" class="card admin-card border-secondary mb-4 p-0 overflow-hidden d-none" style="background: rgba(30, 15, 60, 0.8);">
                                                <img id="preview-img" src="../uploads/rooms/default.jpg" class="card-img-top" style="height: 180px; object-fit: cover;">
                                                <div class="card-body">
                                                    <h5 class="text-white mb-2" id="preview-type">Room No: --</h5>
                                                    <div class="badge badge-primary px-3 mb-3" id="preview-title">--</div>
                                                    <div class="mb-3 text-white-50 small" id="preview-features"></div>
                                                    <div class="p-2 rounded bg-info-transparent text-info small">
                                                        <i class="fas fa-users mr-2"></i> Current Availability: <span id="preview-avail" class="font-weight-bold">0</span> Beds
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="price-summary p-4 mb-4 shadow-lg" style="background: rgba(106, 17, 203, 0.1); border-radius: 20px; border: 1px solid rgba(106, 17, 203, 0.3);">
                                                <div class="mb-3">
                                                    <span class="text-white-50 small text-uppercase">Monthly Commitment</span>
                                                    <h2 class="text-white mb-0">₹<span id="monthly-amt">0</span></h2>
                                                </div>
                                                <hr class="border-secondary op-3">
                                                <div class="mb-2">
                                                    <span class="text-primary font-weight-bold small">TOTAL CONTRACT VALUE</span>
                                                    <h1 class="text-success font-weight-bold mb-0">₹<span id="total-amt">0</span></h1>
                                                    <input type="hidden" name="ta" id="ta-hidden">
                                                    <input type="hidden" name="fpm" id="fpm">
                                                </div>
                                                <p class="text-white-50 mb-0 mt-3 small"><i class="fas fa-info-circle mr-1"></i> Submission starts internal verification.</p>
                                            </div>

                                            <button type="submit" name="submit" class="btn btn-elite btn-block shadow-lg">
                                                SUBMIT APPLICATION <i class="fas fa-paper-plane ml-2"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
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

    <script>
        function getRoomInfo(val) {
            if(!val) { $('#room-preview-card').addClass('d-none'); return; }
            $.ajax({
                type: "POST",
                url: "get-seater.php",
                data: 'roomid=' + val,
                success: function(data) {
                    var room = JSON.parse(data);
                    $('#seater').val(room.seater);
                    $('#fpm').val(room.fees);
                    $('#preview-img').attr('src', '../uploads/rooms/' + (room.image ? room.image : 'default.jpg'));
                    $('#preview-title').text(room.type);
                    $('#preview-type').text('Room No: ' + val);
                    $('#preview-avail').text(room.available);
                    var features = room.features.split(',');
                    var html = '';
                    features.forEach(f => { html += '<span class="badge badge-dark border border-secondary mr-1 mb-1 p-1 small">'+f.trim()+'</span> '; });
                    $('#preview-features').html(html);
                    $('#room-preview-card').removeClass('d-none');
                    calculateTotal();
                }
            });
        }

        function calculateTotal() {
            var baseFee = parseInt($('#fpm').val()) || 0;
            var duration = parseInt($('#duration').val()) || 0;
            var food = parseInt($('input[name="foodstatus"]:checked').val()) || 0;
            var monthly = baseFee + (food == 1 ? 2000 : 0);
            var grandTotal = monthly * duration;
            $('#monthly-amt').text(monthly.toLocaleString());
            $('#total-amt').text(grandTotal.toLocaleString());
            $('#ta-hidden').val(grandTotal);
        }
    </script>
</body>
</html>