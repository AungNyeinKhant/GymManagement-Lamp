<?php  
require 'db_conn.php';
page_protect();
$date= rtrim($_POST['date']);
$details=rtrim($_POST['details']);
$amount=rtrim($_POST['amount']);
$name=rtrim($_POST['name']);
$user=$_SESSION['full_name'];
$acc=time();

if (isset($date) && isset($amount)) {
	
	
    mysqli_query($con,"INSERT INTO acc (date,details,bal,boid,user,name,acc)
VALUES ('$date','$details','$amount','$boid','$user','$name','$acc')");
	  mysqli_query($con,"INSERT INTO acc_entry (date,details,credit,user,name,acc)
VALUES ('$date','Account Created : $details','$amount','$user','$name','$acc')");

echo "<html><head><script>alert('Account Added ');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=new_acc.php'>";
}
else
{
echo "<html><head><script>alert('User NOT Added, Check Again');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=new_acc.php'>";
exit();
}
?>
