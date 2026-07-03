<?php
session_start();
include('../includes/pdocon.php');
include('../includes/check-login.php');
check_login();

if(!isset($_GET['reg_id'])){
    header("Location: dashboard.php");
    exit;
}

$reg_id = $_GET['reg_id'];
$uemail = $_SESSION['login'];

// Fetch registration details
$stmt = $pdo->prepare("SELECT * FROM registration WHERE id = ? AND emailid = ?");
$stmt->execute([$reg_id, $uemail]);
$reg = $stmt->fetch();

if(!$reg || $reg['status'] != 'Accepted'){
    echo "<script>alert('Your application is not yet approved for payment by admin.'); window.location='fees.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure Checkout - Elite Residency</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/dark-theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background: #0b091a !important; }
        .checkout-card {
            background: rgba(30, 15, 60, 0.6);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            border: 1px solid rgba(255,255,255,0.1);
            padding: 40px;
            margin-top: 50px;
        }
        .summary-box {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 15px;
            padding: 20px;
        }
        .form-control {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff !important;
            border-radius: 12px;
            padding: 12px 18px;
        }
        .btn-pay {
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            border: none;
            padding: 15px;
            border-radius: 50px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-pay:hover { transform: scale(1.02); box-shadow: 0 10px 20px rgba(106, 17, 203, 0.4); }
    </style>
</head>
<body>
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <!-- Brand Header -->
                <div class="text-center mb-5 mt-5">
                    <h1 class="elite-logo text-white">ELITE<span class="text-primary">PAY</span></h1>
                    <p class="text-white-50 small">SECURE RESIDENCY SETTLEMENT PORTAL</p>
                </div>

                <div class="checkout-card shadow-lg">
                    <h3 class="text-white mb-4"><i class="fas fa-shopping-basket mr-2 text-primary"></i> Review & Pay</h3>
                    
                    <div class="summary-box mb-5">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white-50">Residency Suite</span>
                            <span class="text-white font-weight-bold">#<?php echo $reg['roomno']; ?> (<?php echo $reg['seater']; ?> Seater)</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white-50">Contract Term</span>
                            <span class="text-white"><?php echo $reg['duration']; ?> Months</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 border-top border-secondary pt-2 mt-2">
                            <span class="text-white">Total Amount Due</span>
                            <span class="text-success h4 font-weight-bold">₹<?php echo number_format($reg['total_amount']); ?></span>
                        </div>
                    </div>

                    <form action="process-payment.php" method="POST">
                        <input type="hidden" name="reg_id" value="<?php echo $reg_id; ?>">
                        <input type="hidden" name="amount" value="<?php echo $reg['total_amount']; ?>">
                        
                        <div class="form-group mb-4">
                            <label class="text-white-50 small ml-2">CREDIT/DEBIT CARD HOLDER</label>
                            <input type="text" class="form-control" placeholder="Full Name" required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="text-white-50 small ml-2">CARD NUMBER</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="•••• •••• •••• ••••" maxlength="19" required>
                                <div class="input-group-append">
                                    <span class="input-group-text bg-transparent border-left-0 border-secondary"><i class="fab fa-cc-visa text-white"></i></span>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-5">
                            <div class="col-6">
                                <label class="text-white-50 small ml-2">EXPIRY DATE</label>
                                <input type="text" class="form-control" placeholder="MM / YY" required>
                            </div>
                            <div class="col-6">
                                <label class="text-white-50 small ml-2">SECURE CVV</label>
                                <input type="password" class="form-control" placeholder="•••" maxlength="3" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-pay btn-block text-white">
                            SECURE AUTHORIZATION <i class="fas fa-lock ml-2 small"></i>
                        </button>
                        
                        <div class="text-center mt-4">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" height="20" class="mr-3 filter-grayscale opacity-50">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" height="15" class="mr-3 filter-grayscale opacity-50">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" height="20" class="filter-grayscale opacity-50">
                        </div>
                    </form>
                </div>
                
                <div class="text-center mt-5">
                    <a href="fees.php" class="text-white-50 small"><i class="fas fa-arrow-left mr-2"></i> Return to Financial Hub</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
