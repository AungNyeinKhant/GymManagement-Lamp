<?php  
require 'db_conn.php';
page_protect();

$invoice=time();
$cid=$_POST['cid'];
$user=$_SESSION['full_name'];
$querycid = "select name from user_data WHERE newid='$cid'";
//echo $query;
$resultcid = mysqli_query($con,$querycid);
$rowcid = mysqli_fetch_array($resultcid,MYSQLI_ASSOC);
$name=$rowcid['name'];

$details=$_POST['details'];
$date=date('Y-m-d');
$accid="000000";

$discount=$_POST['discount'];
$tax=$_POST['tax'];
$subtotal=$_POST['subtotal'];
$paid=$_POST['paid'];
$bal=$_POST['bal'];

$itemid=$_POST['DynamicTextBox'];
$qty=$_POST['DynamicTextBox1'];
$rate=$_POST['DynamicTextBox2'];
$amount=$_POST['DynamicTextBox3'];

if (isset($cid) && isset($subtotal)&& isset($itemid)) {
	
	$size=sizeof($itemid);

for ($i=0;$i<$size;$i++)
{
	$query1 = "select * from stock WHERE rid='$itemid[$i]'";
//echo $query;
$result1 = mysqli_query($con,$query1);
$row1 = mysqli_fetch_array($result1,MYSQLI_ASSOC);
$available=$row1['avail'];
$new_qty=$available-$qty[$i];
		  mysqli_query($con,"UPDATE stock SET avail='$new_qty' WHERE rid='$itemid[$i]'");
		  mysqli_query($con,"INSERT INTO stock_details (rid,details,date,subtracted,customer)
VALUES ('$itemid[$i]','Recipe billed for Customer : $name with Invoice : $invoice , $details','$date','$qty[$i]','$cid')");

mysqli_query($con,"INSERT INTO bill_details (invoice,cid,itemid,rate,qty,amount)
VALUES ('$invoice','$cid','$itemid[$i]','$rate[$i]','$qty[$i]','$amount[$i]')");
  
	}
 mysqli_query($con,"INSERT INTO bill(invoice,date,cid,details,discount,tax,subtotal,paid,bal)
VALUES ('$invoice','$date', '$cid','$details','$discount','$tax','$subtotal','$paid','$bal')");

mysqli_query($con,"INSERT INTO acc_entry(date,acc,credit,details,user)
VALUES ('$date','$accid', '$paid','Payment From customer : $name with details : $details','$user')");

echo "<head><script>alert('Bill Generated');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=new_invoice.php?msg=$text'>";
}
else
{
echo "<head><script>alert('Error,');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=new_invoice.php?msg=$text'>";
exit();
}
?>
