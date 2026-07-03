<?php
include('../includes/dbconn.php');

$sql = "SELECT SUM(amount) as total FROM fees WHERE status = 'Pending'";
$query = $mysqli->query($sql);
$row = $query->fetch_array();
echo $row['total'] ? $row['total'] : 0;
?>
