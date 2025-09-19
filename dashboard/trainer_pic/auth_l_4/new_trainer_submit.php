<?php 
require 'db_conn.php';
page_protect();


$t_id=$_POST['t_id'];
$full_name=rtrim($_POST['name']);
$email=rtrim($_POST['email']);
$address=rtrim($_POST['add']);
$contact=rtrim($_POST['contact']);
$sex=rtrim($_POST['sex']);
$file="";
	if (isset($_FILES["file"]["name"]))
	{
		$time=time();
		$target_dir = "../trainer/";
$target_file = $target_dir . basename($time.$_FILES["file"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);

   move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
       $file=$target_file;
  
	}
    else
	{
		$file="No Files Uploaded";
	}
	$pic="";
	if (isset($_FILES["pic"]["name"]))
	{
		$time=time();
		$target_dir = "../trainer_pic/";
$target_file = $target_dir . basename($time.$_FILES["pic"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);

   move_uploaded_file($_FILES["pic"]["tmp_name"], $target_file);
       $pic=$target_file;
  
	}
    else
	{
		$pic="No Photo Uploaded";
	}

 mysqli_query($con,"INSERT INTO trainer (t_id,name,email,address,contact,sex,pic,document)
VALUES ('$t_id','$full_name','$email','$address','$contact','$sex','$pic','$file')");
echo "<head><script>alert('Trainer Added ,');</script></head></html>";
echo "<meta http-equiv='refresh' content='0; url=view_trainer.php'>";
   

?>