<?php
include('includes/dbconn.php');
$res = $mysqli->query("SELECT count(*) as total FROM rooms");
$count = $res->fetch_object()->total;
echo "Current Rooms: $count\n";

if($count < 50) {
    for($i = $count + 1; $i <= 50; $i++) {
        $type = ($i <= 30) ? 'AC' : 'Non-AC';
        $fees = ($type == 'AC') ? 6000 : 4000;
        $seater = ($type == 'AC') ? 1 : 2;
        $mysqli->query("INSERT INTO rooms (room_no, seater, available_beds, room_type, fees, features) VALUES ($i, $seater, $seater, '$type', $fees, 'WiFi, AC/Fan, Attached Washroom, Study Table')");
    }
    echo "Added " . (50 - $count) . " rooms to reach 50.\n";
}
?>
