<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$dbuser="root";
$dbpass="";
$host="localhost";
$db="hostelmsphp";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
