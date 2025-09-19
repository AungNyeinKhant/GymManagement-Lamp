<?php
error_reporting(0);
date_default_timezone_set("Asia/Yangon");
$host     = "localhost"; // Host name 
$username = "root"; // Mysql username 
$password = ""; // Mysql password 
$db_name  = "gym_mis"; // Database name 

$site_title="ERP GYM";
$login_icon="../login/icon.png";
$login_text="GYM ERP";
$currency_main="MMK";
$address_company="ABC<BR>DEF<BR>123456789";
$footer="<center>GYM Management System - DVELOPED BY INC - PROFESSIONAL ICT SOLUTIONS</center>";

// Connect to server and select databse.
$con = mysqli_connect($host, $username, $password, $db_name);

// Check connection
if (mysqli_connect_errno($con)) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
?>