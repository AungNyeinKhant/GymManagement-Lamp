<?php  
require 'db_conn.php';

page_protect();

$rid=$_POST['rid'];
$num=$_POST['qty'];
$details=$_POST['details'];
$date=$_POST['date'];

if (isset($rid) && isset($num)) {

	$query2 = "select * from stock WHERE rid='$rid'";
//echo $query;
$result2 = mysqli_query($con,$query2);
$row2 = mysqli_fetch_array($result2,MYSQLI_ASSOC);
$available2=$row2['avail'];
$new_qty2=$available2+$num;
		  mysqli_query($con,"UPDATE stock SET avail='$new_qty2' WHERE rid='$rid'");
		  mysqli_query($con,"INSERT INTO stock_details (rid,details,date,added)
VALUES ('$rid','Added Stock with Deatils : $details','$date','$num')");

echo "<head><script>alert('Item Updated');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=add_stock.php'>";
}
else
{
echo "<head><script>alert('Error');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=add_stock.php'>";
exit();
}
?>
