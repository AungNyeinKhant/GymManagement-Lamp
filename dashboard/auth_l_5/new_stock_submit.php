<?php  
require 'db_conn.php';
page_protect();

$name=$_POST['name'];
$itemid=time();
$details=$_POST['details'];
$rate=$_POST['rate'];
$nos="0";
if (isset($name) && isset($itemid)) {
	
$query = "select * from stock WHERE name='$name'";
//echo $query;
$result = mysqli_query($con,$query);

    if(mysqli_affected_rows($con)!=0){  
echo "<head><script>alert('Item Already Available');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=add_stock_new.php>";
exit();
    }
 else
 {mysqli_query($con,"INSERT INTO stock (rid,name,details,avail,rate)
VALUES ('$itemid','$name','$details','$nos','$rate')");
$date=date('Y-m-d');
mysqli_query($con,"INSERT INTO stock_details (rid,details,date,added)
VALUES ('$itemid','Product Added :$details','$date','$nos')");

  
   }

echo "<head><script>alert('Item Added');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=add_stock_new.php?msg=$text'>"; 

}
else
{
	echo "<head><script>alert('Error');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=add_stock_new.php?msg=$text'>";
exit();
}
?>
