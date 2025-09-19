<?php 
require 'db_conn.php';
page_protect();

date_default_timezone_set("Asia/Karachi");
$time1=date('l jS \of F Y h:i:s A');
$memid=$_POST['p_id'];
$status=rtrim($_POST['status']);
$date=rtrim($_POST['date']);
$query3 = "select * from newatt WHERE  memid='$memid' AND date='$date'";
//echo $query;
$result3  = mysqli_query($con, $query3);
$row3 = mysqli_fetch_array($result3, MYSQLI_ASSOC);
if (mysqli_affected_rows($con)==0) {
			mysqli_query($con,"INSERT INTO newatt (memid,status,date,time)
VALUES ('$memid','$status','$date','$time1')");
echo "<head><script>alert(' Added ,');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=add_att.php'>";
}
else
{
	 echo "<head><script>alert('Already Checked for Attendance');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=add_att.php'>";
}


   

?>