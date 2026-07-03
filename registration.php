<?php
session_start();
include('includes/pdocon.php');

if(isset($_POST['submit'])) {
    $regno = $_POST['regno'];
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $contactno = $_POST['contact'];
    $emailid = $_POST['email'];
    $password = md5($_POST['password']);
    
    // Check if email already exists
    $stmt_check = $pdo->prepare("SELECT email FROM userregistration WHERE email = ?");
    $stmt_check->execute([$emailid]);
    
    if($stmt_check->rowCount() > 0) {
        echo "<script>alert('Email already registered!');</script>";
    } else {
        $query = "INSERT INTO userregistration (regNo, firstName, middleName, lastName, gender, contactNo, email, password) VALUES (?,?,?,?,?,?,?,?)";
        $stmt_ins = $pdo->prepare($query);
        if($stmt_ins->execute([$regno, $fname, $mname, $lname, $gender, $contactno, $emailid, $password])) {
            echo "<script>alert('Elite Registration Successful! Please Login.'); window.location.href='login.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elite Registration - HMS</title>
    <link href="dist/css/style.min.css" rel="stylesheet">
    <link href="dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top right, #1e0c3e, #0f0c29);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            padding: 50px 20px;
        }
        .registration-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            padding: 50px;
            width: 100%;
            max-width: 900px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }
        .form-control, .custom-select {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #fff !important;
            border-radius: 12px;
            padding: 12px 18px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.1) !important;
            border-color: #6a11cb !important;
            box-shadow: 0 0 15px rgba(106, 17, 203, 0.3) !important;
        }
        .btn-elite {
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            border: none;
            padding: 15px;
            font-weight: 700;
            letter-spacing: 1px;
            border-radius: 50px;
            transition: 0.4s;
        }
        .btn-elite:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(106, 17, 203, 0.5);
        }
        label { color: rgba(255, 255, 255, 0.6); font-weight: 500; margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="registration-card">
        <div class="text-center mb-5">
            <h1 class="elite-logo mb-1">ELITE<span class="text-primary">HOSTEL</span></h1>
            <p class="text-white-50">Join our premium residential community.</p>
        </div>

        <form method="POST" onsubmit="return validateForm()">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Registration No</label>
                    <input type="text" name="regno" class="form-control" placeholder="Unique ID" required>
                </div>
                <div class="col-md-4 mb-4">
                    <label>First Name</label>
                    <input type="text" name="fname" class="form-control" placeholder="John" required>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Last Name</label>
                    <input type="text" name="lname" class="form-control" placeholder="Doe" required>
                </div>
                
                <div class="col-md-6 mb-4">
                    <label>Gender Orientation</label>
                    <select name="gender" class="form-control" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label>Contact Number</label>
                    <input type="tel" name="contact" class="form-control" placeholder="+xx xxxxxxxxxx" required>
                </div>

                <div class="col-md-12 mb-4">
                    <label>Official Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="student@university.com" required onblur="checkEmail()">
                    <span id="email-status" class="small mt-1 d-block"></span>
                </div>

                <div class="col-md-6 mb-4">
                    <label>Create Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label>Confirm Password</label>
                    <input type="password" name="cpassword" id="cpassword" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <input type="hidden" name="mname" value=""> <!-- Maintain DB compatibility -->
            
            <div class="text-center mt-3">
                <button type="submit" name="submit" class="btn btn-elite btn-block text-white shadow-lg">CREATE ELITE ACCOUNT</button>
                <p class="text-white-50 small mt-4">Already an Elite member? <a href="login.php" class="text-primary font-weight-bold">Sign In</a></p>
                <a href="index.php" class="text-white-50 mt-4 d-inline-block small"><i class="fas fa-arrow-left mr-2"></i> Return to Homepage</a>
            </div>
        </form>
    </div>

    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    <script>
        function validateForm() {
            var pwd = $("#password").val();
            var cpwd = $("#cpassword").val();
            if (pwd !== cpwd) {
                alert("Passwords do not match!");
                return false;
            }
            return true;
        }

        function checkEmail() {
            var email = $("#email").val();
            if(email != "") {
                $.ajax({
                    url: "student/check-availability.php",
                    data: 'emailid=' + email,
                    type: "POST",
                    success: function(data) {
                        $("#email-status").html(data);
                    }
                });
            }
        }
    </script>
</body>
</html>
