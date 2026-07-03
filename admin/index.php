<?php
session_start();
include('../includes/dbconn.php');
if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $password = md5($password);
    $stmt=$mysqli->prepare("SELECT username,email,password,id FROM admin WHERE (userName=?|| email=?) and password=? ");
    $stmt->bind_param('sss',$username,$username,$password);
    $stmt->execute();
    $stmt -> bind_result($username,$email_db,$password_db,$id);
    $rs=$stmt->fetch();
    $_SESSION['id']=$id;
    if($rs){
        header("location:dashboard.php");
    } else {
        echo "<script>alert('Invalid Username/Email or password');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Elite Hostel</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e1e2f, #2d2d44, #121212);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        .auth-card {
            background: rgba(45, 45, 68, 0.4);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.6);
            animation: fadeIn 0.8s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 12px;
            padding: 12px 20px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #f62d51;
            box-shadow: 0 0 10px rgba(246, 45, 81, 0.3);
            color: #fff;
        }
        .btn-login {
            background: linear-gradient(to right, #f62d51, #bd2130);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(246, 45, 81, 0.4);
        }
        .auth-logo {
            width: 80px;
            margin-bottom: 20px;
        }
        .link-text {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="auth-card text-center">
        <h1 class="elite-logo mb-1">ELITE<span style="color: #f62d51;">ADMIN</span></h1>
        <p class="text-white-50 mb-4 small">SECURE PORTAL LOGIN</p>
        <form method="POST">
            <div class="form-group text-left mb-4">
                <label class="text-white-50 small ml-2">USER NAME / EMAIL</label>
                <input type="text" name="username" class="form-control" placeholder="admin" required>
            </div>
            <div class="form-group text-left mb-4">
                <label class="text-white-50 small ml-2">PASSWORD</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" name="login" class="btn btn-danger btn-block btn-login text-white mb-4">SECURE LOGIN</button>
            <div class="mt-4 pt-3 border-top border-secondary">
                <a href="../index.php" class="link-text small"><i class="fas fa-arrow-left"></i> Main Site</a>
            </div>
        </form>
    </div>
    <script src="../assets/libs/jquery/dist/jquery.min.js "></script>
    <script>
        $(".preloader ").fadeOut();
    </script>
</body>
</html>