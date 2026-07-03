<?php
session_start();
include('includes/dbconn.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elite Hostel - Premium Student Living</title>
    <link href="dist/css/style.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6a11cb;
            --secondary: #2575fc;
            --dark: #0f0c29;
            --accent: #00d2ff;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--dark);
            color: #fff;
        }
        .navbar {
            background: rgba(15, 12, 41, 0.8) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .hero {
            background: linear-gradient(rgba(15, 12, 41, 0.7), rgba(15, 12, 41, 0.7)), url('assets/images/big/img1.jpg');
            background-size: cover;
            background-position: center;
            height: 90vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 150px;
            background: linear-gradient(to top, var(--dark), transparent);
        }
        .hero-content h1 {
            font-size: 4.5rem;
            font-weight: 800;
            background: linear-gradient(to right, #fff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            transition: 0.4s;
        }
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-10px);
            border-color: var(--primary);
        }
        .btn-premium {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border: none;
            color: #fff;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 10px 20px rgba(106, 17, 203, 0.3);
            transition: 0.3s;
        }
        .btn-premium:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 25px rgba(106, 17, 203, 0.5);
            color: #fff;
        }
        .section-title {
            font-weight: 800;
            margin-bottom: 50px;
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            width: 60%;
            height: 4px;
            background: var(--primary);
            position: absolute;
            bottom: -15px;
            left: 0;
            border-radius: 2px;
        }
        .room-img {
            height: 250px;
            object-fit: cover;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }
        .feature-icon {
            color: var(--accent);
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top py-3">
        <div class="container">
            <a class="navbar-brand elite-logo h3 mb-0" href="#">ELITE<span class="text-primary">HOSTEL</span></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item"><a class="nav-link mx-2" href="#rooms">Rooms</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="#facilities">Facilities</a></li>
                    <li class="nav-item ml-lg-4"><a class="nav-link btn btn-outline-light px-4 rounded-pill" href="login.php">Sign In</a></li>
                    <li class="nav-item ml-lg-2"><a class="btn btn-premium" href="registration.php">Join Now</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <header class="hero">
        <div class="container">
            <div class="row hero-content">
                <div class="col-lg-7">
                    <span class="badge badge-primary px-3 py-2 rounded-pill mb-4">REDEFINING STUDENT LIVING</span>
                    <h1>Your Future Home <br>Awaits Here.</h1>
                    <p class="lead text-white-50 mb-5 mt-4">Experience the perfect blend of comfort, technology, and community in the heart of the city.</p>
                    <div class="d-flex align-items-center">
                        <a href="registration.php" class="btn btn-premium btn-lg mr-4">Explore Rooms</a>
                        <div class="d-flex align-items-center text-white-50">
                            <i class="fas fa-play-circle fa-2x mr-2 text-primary"></i>
                            <span>Virtual Tour</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Stats -->
    <section class="py-5" style="margin-top: -50px; position: relative; z-index: 10;">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center">
                        <h2 class="font-weight-bold text-primary">500+</h2>
                        <p class="mb-0 text-white-50">Happy Residents</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center">
                        <h2 class="font-weight-bold text-primary">50</h2>
                        <p class="mb-0 text-white-50">Luxury Rooms</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center">
                        <h2 class="font-weight-bold text-primary">24/7</h2>
                        <p class="mb-0 text-white-50">Security Guard</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center">
                        <h2 class="font-weight-bold text-primary">FREE</h2>
                        <p class="mb-0 text-white-50">High Speed WiFi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rooms -->
    <section id="rooms" class="py-5 mt-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h2 class="section-title">Premium Living Spaces</h2>
                    <p class="text-white-50">Choose from a variety of rooms tailored for your needs.</p>
                </div>
                <a href="login.php" class="text-accent mb-2">View All Rooms <i class="fas fa-arrow-right ml-2"></i></a>
            </div>
            
            <div class="row">
                <?php
                $ret = "SELECT * FROM rooms GROUP BY room_type LIMIT 3";
                $stmt = $mysqli->query($ret);
                while($row = $stmt->fetch_assoc()) {
                ?>
                <div class="col-lg-4 mb-4">
                    <div class="glass-card h-100 overflow-hidden">
                        <img src="uploads/rooms/<?php echo $row['image'] ?: 'default-room.jpg'; ?>" class="room-img w-100" alt="Room">
                        <div class="p-4">
                            <span class="badge badge-primary mb-2"><?php echo $row['room_type']; ?></span>
                            <h4 class="font-weight-bold mb-3"><?php echo $row['seater']; ?> Seater Elite Suite</h4>
                            <div class="mb-4 text-white-50 small">
                                <div class="mb-1"><i class="fas fa-check-circle feature-icon"></i> High Speed Internet</div>
                                <div class="mb-1"><i class="fas fa-check-circle feature-icon"></i> Attached Modern Washroom</div>
                                <div><i class="fas fa-check-circle feature-icon"></i> Air Conditioning Available</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary">
                                <div class="h3 font-weight-bold mb-0 text-accent">₹<?php echo $row['fees']; ?><small class="text-white-50 h6">/mo</small></div>
                                <a href="registration.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-5 mt-5" style="background: rgba(0,0,0,0.3);">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h3 class="font-weight-bold mb-4 text-primary">ELITEHOSTEL</h3>
                    <p class="text-white-50">Providing the best living experience for students since 2010. Excellence in comfort and safety.</p>
                </div>
                <div class="col-md-2 mb-4">
                    <h5 class="font-weight-bold mb-4">Quick Links</h5>
                    <ul class="list-unstyled text-white-50 small">
                        <li class="mb-2"><a href="#" class="text-white-50">About Us</a></li>
                        <li class="mb-2"><a href="#rooms" class="text-white-50">Our Rooms</a></li>
                        <li class="mb-2"><a href="registration.php" class="text-white-50">Registration</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h5 class="font-weight-bold mb-4">Support</h5>
                    <ul class="list-unstyled text-white-50 small">
                        <li class="mb-2"><a href="#" class="text-white-50">Contact Us</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50">Terms of Use</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="font-weight-bold mb-4">Stay Connected</h5>
                    <div class="d-flex">
                        <a href="#" class="btn btn-outline-light btn-sm mr-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm mr-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm mr-2"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr class="border-secondary mt-5">
            <div class="text-center text-white-50 small">
                &copy; <?php echo date('Y'); ?> Elite Hostel Management System. Handcrafted for Excellence.
            </div>
        </div>
    </footer>

    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
