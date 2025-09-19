<?php
session_start();
include 'db_conn.php';
$digits = 5;
$number=rand(pow(10, $digits-1), pow(10, $digits)-1);
$name    = $number;
$newname = "../images/" . $name . ".jpg";
$query2 = "select * from user_data WHERE newid='$name'";

//echo $query;
$result2 = mysqli_query($con, $query2);

if (mysqli_affected_rows($con)!=0) {
    
} else {
    mysqli_query($con, "DELETE FROM user_data WHERE wait='yes'");
    
    $file    = file_put_contents($newname, file_get_contents('php://input'));
mysqli_query($con, "DELETE FROM user_data WHERE wait='yes'");

$sql = "Insert into user_data(wait,newid,pic_add) values('yes','$name','$newname')";
$result = mysqli_query($con, $sql) or die("Error in query");
}

?>

