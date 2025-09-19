<?php  
require 'db_conn.php';
page_protect();

$invoice=$_POST['invoice'];

$amount=$_POST['amount'];
$accid="000000";
$user=$_SESSION['full_name'];
$date=date('Y-m-d');
$name=$_POST['name'];
$details="Balance pay of $amount on Date $date";
if (isset($invoice) && isset($amount)) {
	

	$query1 = "select bal from bill WHERE invoice='$invoice'";
//echo $query;
$result1 = mysqli_query($con,$query1);
$row1 = mysqli_fetch_array($result1,MYSQLI_ASSOC);
$available=$row1['bal'];
$new_qty=$available-$amount;
		  mysqli_query($con,"UPDATE bill SET bal='$new_qty' WHERE invoice='$invoice'");
		  $query22 = "select details from bill WHERE invoice='$invoice'";
//echo $query;
$result22 = mysqli_query($con,$query22);
$row22 = mysqli_fetch_array($result22,MYSQLI_ASSOC);
$details1=$row22['details'];
$details=$details1."<br>".$details;
 mysqli_query($con,"UPDATE bill SET details='$details' WHERE invoice='$invoice'");
mysqli_query($con,"INSERT INTO acc_entry(date,acc,credit,details,user)
VALUES ('$date','$accid', '$amount','Balance Pay From customer : $name','$user')");

echo "<head><script>alert('Added');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=view_invoices.php?msg=$text'>";
}
else
{
echo "<head><script>alert('Error,');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=view_invoices.php?msg=$text'>";
exit();
}
?>
