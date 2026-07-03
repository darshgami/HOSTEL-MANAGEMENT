<?php
include('includes/dbconn.php');
// Add id_proof to registration
$mysqli->query("ALTER TABLE registration ADD COLUMN id_proof VARCHAR(255) AFTER emailid");
echo "Registration table updated with id_proof.\n";

// Ensure rooms has required fields
$mysqli->query("ALTER TABLE rooms ADD COLUMN available_beds INT DEFAULT seater AFTER seater");
echo "Rooms table updated with available_beds.\n";

// Add total_amount to fees? It's already in registration or fees?
// The user says "calculate automatic fee... both monthly and total amount"

// Add hostel_gallery if not exists
$mysqli->query("CREATE TABLE IF NOT EXISTS hostel_gallery (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(255), image_path VARCHAR(255))");
echo "Hostel Gallery table ensured.\n";
?>
