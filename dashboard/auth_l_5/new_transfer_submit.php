<?php  
require 'db_conn.php';
page_protect();
$date= $_POST['date'];
$from=ltrim(rtrim($_POST['from']));
$to=ltrim(rtrim($_POST['to']));
$total=rtrim($_POST['total']);
$details=rtrim($_POST['details']);
$user=$_SESSION['full_name'];

if (isset($from) && isset($to)) {
$query = "select * from acc WHERE acc='$from'";
//echo $query;
$result = mysqli_query($con,$query);

        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
		$fromname=$row['name'];
		$bal1=$row['bal'];

		$querymid = "select * from acc WHERE acc='$to'";
//echo $query;
$resultmid = mysqli_query($con,$querymid);

        $rowmid = mysqli_fetch_array($resultmid, MYSQLI_ASSOC);
		$toname=$rowmid['name'];
	$bal2=$rowmid['bal'];

mysqli_query($con,"INSERT INTO acc_entry (date,acc,debit,user,name,details)
VALUES ('$date','$from','$total','$user','$fromname','Transfer to account : $toname , $details')");
 mysqli_query($con,"INSERT INTO acc_entry (date,acc,credit,user,name,details)
VALUES ('$date','$to','$total','$user','$toname','Transfer From account : $fromname , $details')");
		
	$mybal1=$bal1-$total+0;
$sql = "UPDATE acc SET bal='$mybal1' WHERE acc='$from'";

$con->query($sql);
										
$mybal2=$bal2+$total+0;
$sql2 = "UPDATE acc SET bal='$mybal2' WHERE acc='$to'";

$con->query($sql2);


echo "<html><head><script>alert('Transfer Done');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=transfer.php'>";
}
else
{
echo "<html><head><script>alert(' NOT Added, Check Again');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=transfer.php'>";
exit();
}
?>
