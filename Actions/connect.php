<?php 
$con = mysqli_connect("localhost", "root", "demo123", "votingsystem");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
