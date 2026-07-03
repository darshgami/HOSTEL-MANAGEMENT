<?php
include('includes/dbconn.php');

// Add status to registration if it doesn't exist
$mysqli->query("ALTER TABLE registration ADD COLUMN IF NOT EXISTS status VARCHAR(50) DEFAULT 'Pending' AFTER pmntPincode");

// Ensure rooms are 50, with 30 AC (capacity 4) and 20 Non-AC (capacity 5)
$mysqli->query("TRUNCATE TABLE rooms"); // Reset for clean state as requested

for($i=1; $i<=30; $i++){
    $type = "AC";
    $cap = 4;
    $fee = 6000;
    $feat = "Air Conditioner, WiFi, Attached Washroom, Study Table, Wardrobe";
    $mysqli->query("INSERT INTO rooms (room_no, seater, available_beds, room_type, fees, features) VALUES ($i, $cap, $cap, '$type', $fee, '$feat')");
}

for($i=31; $i<=50; $i++){
    $type = "Non-AC";
    $cap = 5;
    $fee = 4000;
    $feat = "Fan, WiFi, Shared Washroom, Study Table";
    $mysqli->query("INSERT INTO rooms (room_no, seater, available_beds, room_type, fees, features) VALUES ($i, $cap, $cap, '$type', $fee, '$feat')");
}

echo "Database modernized. 50 premium suites recalibrated (AC: 4 pax, Non-AC: 5 pax). Status engine initialized.";
?>
