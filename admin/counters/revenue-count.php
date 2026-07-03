<?php
    include '../includes/dbconn.php';

    $sql = "SELECT SUM(feespm * duration) as total FROM registration";
    $query = $mysqli->query($sql);
    $row = $query->fetch_assoc();
    echo "₹" . number_format($row['total']);
?>
