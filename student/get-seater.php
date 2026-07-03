<?php
include('../includes/pdocon.php');

if(!empty($_POST["roomid"])) {	
    $id = $_POST['roomid'];
    $stmt = $pdo->prepare("SELECT * FROM rooms WHERE room_no = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    
    if($row){
        $rno = $row['room_no'];
        $stmt2 = $pdo->prepare("SELECT count(*) as total FROM registration WHERE roomno = ?");
        $stmt2->execute([$rno]);
        $res2 = $stmt2->fetch();
        $booked = $res2['total'];
        $available = $row['seater'] - $booked;
        
        echo json_encode([
            'seater' => $row['seater'],
            'fees' => $row['fees'],
            'type' => $row['room_type'],
            'features' => $row['features'],
            'image' => $row['image'] ?: 'default.jpg',
            'available' => $available
        ]);
    }
}
?>