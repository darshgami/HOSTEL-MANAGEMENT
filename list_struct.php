<?php
include('includes/dbconn.php');

function showStruct($table) {
    global $mysqli;
    echo "\nTable: $table\n";
    $res = $mysqli->query("DESCRIBE $table");
    while($row = $res->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
}

showStruct('rooms');
showStruct('registration');
showStruct('notifications');
showStruct('fees');
showStruct('complaints');
showStruct('userregistration');
?>
