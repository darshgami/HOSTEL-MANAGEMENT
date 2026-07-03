<?php
include('../includes/dbconn.php');

// Update AC rooms to 6000
$q1 = "UPDATE rooms SET fees = 6000 WHERE room_type = 'AC'";
$mysqli->query($q1);

// Update Non-AC rooms to 4000
$q2 = "UPDATE rooms SET fees = 4000 WHERE room_type = 'Non-AC'";
$mysqli->query($q2);

echo "Room prices updated successfully!";
?>
