<?php
session_start();
include('includes/pdocon.php');

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    
    $stmt = $pdo->prepare("SELECT email, password, id FROM userregistration WHERE email = ? AND password = ?");
    $stmt->execute([$email, $password]);
    $user = $stmt->fetch();
    
    if($user){
        $_SESSION['id'] = $user['id'];
        $_SESSION['login'] = $user['email'];
        
        $uid = $user['id'];
        $uemail = $user['email'];
        $ip = $_SERVER['REMOTE_ADDR'];
        
        $log_stmt = $pdo->prepare("INSERT INTO userLog (userId, userEmail, userIp, city, country) VALUES (?, ?, ?, '', '')");
        $log_stmt->execute([$uid, $uemail, $ip]);
        
        header("location:student/dashboard.php");
        exit;
    } else {
        echo "<script>alert('Invalid Access: Access Denied. Check your credentials.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elite Access - HMS</title>
    <link href="dist/css/style.min.css" rel="stylesheet">
    <link href="dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 50px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .form-control {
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
    </style>
</head>
<body>
    <div class="login-card text-center">
        <h1 class="elite-logo mb-1">ELITE<span class="text-primary">HOSTEL</span></h1>
        <p class="text-white-50 mb-4 small">STUDENT AUTHENTICATION PORTAL</p>
        
        <form method="POST">
            <div class="form-group text-left mb-4">
                <label class="text-white-50 small ml-2">ACCESS EMAIL</label>
                <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
            </div>
            
            <div class="form-group text-left mb-4">
                <label class="text-white-50 small ml-2">PASSWORD</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="remember">
                    <label class="custom-control-label text-white-50 small" for="remember">Maintain Access Mode</label>
                </div>
                <a href="#" class="text-primary small font-weight-bold">Recovery?</a>
            </div>
            
            <button type="submit" name="login" class="btn btn-elite btn-block text-white mb-4">SECURE LOGIN</button>
            
            <p class="text-white-50 small">New Elite resident? <a href="registration.php" class="text-primary font-weight-bold">Apply Now</a></p>
            
            <div class="mt-4 pt-3 border-top border-secondary">
                <a href="index.php" class="text-white-50 small"><i class="fas fa-arrow-left mr-1"></i> Public Terminal</a>
                <span class="mx-2 text-secondary">|</span>
                <a href="admin/index.php" class="text-danger small font-weight-bold">Command Portal (Admin)</a>
            </div>
        </form>
    </div>

    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>