<?php
session_start();
include 'db_conn.php';

$name    = $_GET['memid'];
$newname = "../images/" . $name . ".jpg";

    
    $file    = file_put_contents($newname, file_get_contents('php://input'));




?>

