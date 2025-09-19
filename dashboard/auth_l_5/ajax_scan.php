
<?php
include('db_conn.php');

if (isset($_POST['id'])) {
	date_default_timezone_set("Asia/Karachi");
	if (strlen($_POST['id'])>4)
	{
	$memid=$_POST['id'];
	$name="";
    $query = "select * from subsciption WHERE  mem_id='$memid' AND renewal='yes'";

//echo $query;
$result  = mysqli_query($con, $query);
	$query1 = "select * from user_data WHERE  newid='$memid'";
//echo $query;
$result1  = mysqli_query($con, $query1);
$row1 = mysqli_fetch_array($result1, MYSQLI_ASSOC);
if (mysqli_affected_rows($con) ==1) {
    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
        $name=$row['name'];
		echo "<div class='pull-left'>
			<img src='../images/". $memid.".jpg'  width='200' height='200' />
			
		</div>
		
		<div class='right'>
		<h3>Welcome : ".$name."</h3><p><h3>
		<span style='color:green'>Your Membership Package Expiry :<p>".$row['expiry']."<br>
		Your Unpaid Amount (If Any) :".$row['bal']."<br>Your Birthday :".$row1['dob']."</span></h3>";
		$dob=$row1['dob'];
		$today=date('Y-m-d');
		$time1=date('l jS \of F Y h:i:s A');
		if ($today == $dob)
		{
			echo "<h3><span style='color:red'>Happy Birthday</span></h3>";
			
		}
		else
		{
			
		}
		$expiry=$row['exp_time'];
		$time=time();
		
		if($expiry<$time)
		{
			echo "<h3><span style='color:red'>Your Pacakge is Expired</span></h3>";
			$query3 = "select * from newatt WHERE  memid='$memid' AND date='$today'";
//echo $query;
$result3  = mysqli_query($con, $query3);
$row3 = mysqli_fetch_array($result3, MYSQLI_ASSOC);
if (mysqli_affected_rows($con)==0) {
			mysqli_query($con,"INSERT INTO newatt (memid,status,date,time)
VALUES ('$memid','Present','$today','$time1')");
}
else
{
	 echo "<h4><span style='color:red'>Already Checked for Attendance</h4></span>";
    echo "<meta http-equiv='refresh' content='1; url=scanner.php'>";
}
		}
		else
		{
			$query3 = "select * from newatt WHERE  memid='$memid' AND date='$today'";
//echo $query;
$result3  = mysqli_query($con, $query3);
$row3 = mysqli_fetch_array($result3, MYSQLI_ASSOC);
if (mysqli_affected_rows($con)==0) {
			mysqli_query($con,"INSERT INTO newatt (memid,status,date)
VALUES ('$memid','Present','$today')");
}
else
{
	 echo "<h4><span style='color:red'>Already Checked for Attendance</h4></span>";
    echo "<meta http-equiv='refresh' content='1; url=scanner.php'>";
}
		}
		echo "<meta http-equiv='refresh' content='1; url=scanner.php'>";
    }
}
else
{
	echo "<div class='pull-left'>
			<img src='member.png'  width='200' height='200' />
			
		</div>
		
		<div class='right'>
		<h2>Invalid ID</h2>
		<span>Please Scan Again</span>";
		echo "<meta http-equiv='refresh' content='1; url=scanner.php'>";
}
    
}
else
{
	echo "<div class='pull-left'>
			<img src='member.png'  width='200' height='200' />
			
		</div>
		
		<div class='right'>
		<h2>Invalid ID</h2>
		<span>Please Scan Again</span>";
		echo "<meta http-equiv='refresh' content='1; url=scanner.php'>";
}
}


else
{
	echo "<div class='pull-left'>
			<img src='member.png'  width='200' height='200' />
			
		</div>
		
		<div class='right'>
		<h2>Invalid ID</h2>
		<span>Please Scan Again</span>";
		echo "<meta http-equiv='refresh' content='1; url=scanner.php'>";
}


?>