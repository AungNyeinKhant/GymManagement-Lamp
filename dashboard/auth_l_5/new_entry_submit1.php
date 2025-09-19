<?php  
require 'db_conn.php';
page_protect();
$date= rtrim($_POST['date']);
$details=rtrim($_POST['details']);
$credit=rtrim($_POST['credit']);
$debit=rtrim($_POST['debit']);
$acc=rtrim($_POST['acc']);
$user=$_SESSION['full_name'];
if (isset($date) && isset($acc)) {

	  mysqli_query($con,"INSERT INTO acc_entry (date,details,credit,debit,user,acc)
VALUES ('$date','$details','$credit','$debit','$user','$acc')");

$query = "select bal from acc WHERE  acc='$acc'";

//echo $query;
$result = mysqli_query($con,$query);
$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
$bal=$row['bal'];
$mybal=$bal+$credit-$debit+0;
$sql = "UPDATE acc SET bal='$mybal' WHERE acc='$acc'";

$con->query($sql);

echo "<html><head><script>alert('Entry Added ');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=new_entry1.php'>";
}
else
{
echo "<html><head><script>alert('ERROR, Check Again');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=new_entry1.php'>";
exit();
}
?>
